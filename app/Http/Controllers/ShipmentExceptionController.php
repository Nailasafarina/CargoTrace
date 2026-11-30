<?php

namespace App\Http\Controllers;

use App\Enums\ExceptionSeverity;
use App\Enums\ExceptionStatus;
use App\Enums\ExceptionType;
use App\Http\Requests\ShipmentException\StoreShipmentExceptionRequest;
use App\Http\Requests\ShipmentException\UpdateShipmentExceptionStatusRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipmentExceptionController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    /**
     * Display a centralized listing of shipment exceptions.
     * Scoped to customer's own shipments for Customer role; full fleet for Admin and Operator.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ShipmentException::with(['shipment.carrier', 'shipment.customer', 'creator', 'resolver']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', fn ($q) => $q->where('customer_id', $user->id));
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($severity = $request->input('severity')) {
            $query->where('severity', $severity);
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('shipment', fn ($sq) => $sq->where('shipment_number', 'like', "%{$search}%"));
            });
        }

        $exceptions = $query->latest('detected_at')->paginate(10)->withQueryString();
        $statuses = ExceptionStatus::cases();
        $severities = ExceptionSeverity::cases();
        $types = ExceptionType::cases();

        return view('exceptions.index', compact('exceptions', 'statuses', 'severities', 'types'));
    }

    /**
     * Store a newly created exception for the shipment.
     */
    public function store(StoreShipmentExceptionRequest $request, Shipment $shipment): RedirectResponse|JsonResponse
    {
        $exception = $this->exceptionService->createException(
            $shipment,
            $request->validated(),
            $request->user()
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Shipment exception flagged successfully.',
                'exception' => $exception,
            ], 201);
        }

        return redirect()->route('shipments.show', $shipment)
            ->with('status', 'Shipment exception successfully flagged and operational alert broadcasted.');
    }

    /**
     * Update the lifecycle status of an existing exception.
     */
    public function update(UpdateShipmentExceptionStatusRequest $request, ShipmentException $exception): RedirectResponse|JsonResponse
    {
        $updatedException = $this->exceptionService->updateStatus(
            $exception,
            $request->validated('status'),
            $request->validated('resolution_notes'),
            $request->user()
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Exception status updated successfully.',
                'exception' => $updatedException,
            ], 200);
        }

        return redirect()->route('shipments.show', $exception->shipment_id)
            ->with('status', "Exception #{$exception->id} status updated to {$updatedException->status->label()}.");
    }
}
