<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Helpers\Gps;
use App\Helpers\Upload;
use App\Models\Customer;
use App\Models\CustomerHistory;
use App\Models\CustomerStatus;
use App\Models\GpsTracking;
use App\Models\SalesVisit;

class SalesController extends Controller
{
    public function index(): void
    {
        $role = Auth::role();
        $execId = $role === 'sales_executive' ? Auth::id() : null;

        $filters = ['sales_executive_id' => $execId];
        $assignedCustomers = Customer::search(array_filter($filters), 1, 50)['rows'];

        $this->view('sales.dashboard', [
            'title' => 'Sales Dashboard',
            'todaysVisits' => SalesVisit::today($execId),
            'assignedCustomers' => $assignedCustomers,
        ]);
    }

    public function visits(): void
    {
        $role = Auth::role();
        $execId = $role === 'sales_executive' ? Auth::id() : null;

        $this->view('sales.visits', [
            'title' => 'Visits',
            'visits' => SalesVisit::today($execId),
        ]);
    }

    public function createVisit(): void
    {
        $role = Auth::role();
        $execId = $role === 'sales_executive' ? Auth::id() : null;
        $filters = ['sales_executive_id' => $execId];

        $this->view('sales.visit_form', [
            'title' => 'Plan Visit',
            'customers' => Customer::search(array_filter($filters), 1, 200)['rows'],
        ]);
    }

    public function storeVisit(): void
    {
        $customerId = (int) $this->input('customer_id');
        if (!$customerId) {
            $this->flash('error', 'Please select a customer.');
            $this->redirect('/sales/visits/create');
        }

        $visitId = SalesVisit::insert([
            'customer_id' => $customerId,
            'sales_executive_id' => Auth::id(),
            'visit_date' => date('Y-m-d'),
            'visit_status' => 'pending',
        ]);

        CustomerHistory::log($customerId, 'visit', 'Sales visit planned', Auth::id());

        $this->flash('success', 'Visit created. You can now check in when you arrive.');
        $this->redirect('/sales/visits/' . $visitId);
    }

    public function showVisit(string $id): void
    {
        $visit = SalesVisit::rawOne(
            'SELECT v.*, c.customer_name, c.company_name, c.address, c.city, c.latitude AS customer_lat, c.longitude AS customer_lng
             FROM sales_visits v JOIN customers c ON c.id = v.customer_id WHERE v.id = ?',
            [(int) $id]
        );
        if (!$visit) {
            $this->flash('error', 'Visit not found.');
            $this->redirect('/sales/visits');
        }

        $this->view('sales.visit_show', [
            'title' => 'Visit Detail',
            'visit' => $visit,
        ]);
    }

    public function checkin(string $id): void
    {
        $visitId = (int) $id;
        $lat = (float) $this->input('latitude');
        $lng = (float) $this->input('longitude');

        SalesVisit::update($visitId, [
            'checkin_time' => date('Y-m-d H:i:s'),
            'checkin_lat' => $lat,
            'checkin_lng' => $lng,
        ]);

        GpsTracking::record((int) Auth::id(), $visitId, $lat, $lng);

        $this->flash('success', 'Checked in successfully.');
        $this->redirect('/sales/visits/' . $id);
    }

    public function checkout(string $id): void
    {
        $visitId = (int) $id;
        $visit = SalesVisit::find($visitId);
        if (!$visit) {
            $this->flash('error', 'Visit not found.');
            $this->redirect('/sales/visits');
        }

        $lat = (float) $this->input('latitude');
        $lng = (float) $this->input('longitude');
        $distance = Gps::distanceKm(
            $visit['checkin_lat'] !== null ? (float) $visit['checkin_lat'] : null,
            $visit['checkin_lng'] !== null ? (float) $visit['checkin_lng'] : null,
            $lat,
            $lng
        );

        $visitStatus = $this->input('visit_status', 'visited');

        $update = [
            'checkout_time' => date('Y-m-d H:i:s'),
            'checkout_lat' => $lat,
            'checkout_lng' => $lng,
            'distance_km' => $distance,
            'meeting_notes' => $this->input('meeting_notes'),
            'visit_status' => $visitStatus,
        ];

        $customerPhoto = Upload::handle('customer_photo', 'visits/customer_photos');
        if ($customerPhoto) $update['customer_photo'] = $customerPhoto;

        $shopPhoto = Upload::handle('shop_photo', 'visits/shop_photos');
        if ($shopPhoto) $update['shop_photo'] = $shopPhoto;

        $businessCard = Upload::handle('business_card', 'visits/business_cards');
        if ($businessCard) $update['business_card'] = $businessCard;

        $document = Upload::handle('document_upload', 'visits/documents');
        if ($document) $update['document_upload'] = $document;

        $voiceNote = Upload::handle('voice_note', 'visits/voice_notes');
        if ($voiceNote) $update['voice_note'] = $voiceNote;

        SalesVisit::update($visitId, $update);
        GpsTracking::record((int) Auth::id(), $visitId, $lat, $lng);

        $customer = Customer::find((int) $visit['customer_id']);
        if ($customer) {
            $statusMap = [
                'visited' => 'visited', 'follow_up' => 'follow_up', 'na' => 'na',
                'ordered' => 'ordered', 'difficult_client' => 'difficult_client', 'dormant' => 'dormant',
            ];
            $newStatus = $statusMap[$visitStatus] ?? 'visited';
            Customer::update((int) $customer['id'], ['status' => $newStatus]);
            CustomerStatus::log((int) $customer['id'], $customer['status'], $newStatus, $customer['flag'], $customer['flag'], 'Updated after sales visit checkout', Auth::id());
            CustomerHistory::log((int) $customer['id'], 'visit', "Visit completed, status set to " . status_label($newStatus), Auth::id());
        }

        $this->flash('success', 'Checked out and visit updated.');
        $this->redirect('/sales/visits/' . $id);
    }
}
