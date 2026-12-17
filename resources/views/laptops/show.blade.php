@extends('layouts.app')

@php
    $isStaff = auth()->user()->hasRole('admin', 'admin_bengkel');
    $canManage = auth()->user()->hasRole('admin') || $laptop->user_id === auth()->id();
    $backUrl = $booking ? route('tracking.index') : route('laptops.index');
@endphp

@section('title', $laptop->displayName().' - Service Progress')

@section('content')
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon"><i class="pe-7s-note2 icon-gradient bg-mean-fruit"></i></div>
                <div>
                    {{ $laptop->displayName() }}
                    <div class="page-title-subheading">
                        {{ $laptop->serial_number ? 'S/N '.$laptop->serial_number : 'No serial number' }}
                        @if ($isStaff) &middot; Owner: {{ $laptop->owner->name }} @endif
                    </div>
                </div>
            </div>
            <div class="page-title-actions d-flex gap-2">
                <a href="{{ $backUrl }}" class="btn btn-outline-secondary"><i class="fa fa-arrow-left"></i> Back</a>
            </div>
        </div>
    </div>

    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if (session($key))
            <div class="alert alert-{{ $type }}">{{ session($key) }}</div>
        @endif
    @endforeach

    @if (! $booking)
        <div class="card mb-3">
            <div class="card-body text-center text-muted py-5">This laptop has no service booking yet.</div>
        </div>

        @if ($canManage)
            <form method="POST" action="{{ route('laptops.destroy', $laptop) }}"
                  onsubmit="return confirm('Delete {{ e($laptop->displayName()) }}? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i> Delete laptop</button>
            </form>
        @endif
    @else
        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $booking->code() }}</strong> &middot; {{ $booking->namaBengkel() }} &middot; {{ $booking->service_name ?: '-' }}
                    <div class="text-muted small">{{ $booking->issue }}</div>
                </div>
                <span class="tc-badge {{ $current->badgeClass() }}">{{ $current->label() }}</span>
            </div>
        </div>

        @if ($isStaff)
            <div class="card mb-3">
                <div class="card-header">Add progress update</div>
                <div class="card-body">
                    @if ($current->isTerminal())
                        <div class="text-muted">
                            This service is {{ strtolower($current->label()) }}, so no more updates can be added.
                            If the last update was a mistake, delete it below.
                        </div>
                    @else
                        <form method="POST" action="{{ route('updates.store', $booking) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="status">Status</label>
                                <select id="status" name="status" class="form-select" required>
                                    @foreach ($statusOptions as $opt)
                                        <option value="{{ $opt->value }}" @selected(old('status', $suggested->value) === $opt->value)>{{ $opt->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="note">Note</label>
                                <textarea id="note" name="note" rows="3" maxlength="1000" required
                                          class="form-control" placeholder="e.g. Fan replaced, running stress test.">{{ old('note') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Add update</button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        <div class="card mb-3">
            <div class="card-header">Progress updates</div>
            <ul class="list-group list-group-flush">
                @foreach ($updates as $u)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $u->status->label() }}</strong>
                            <span class="text-muted small">{{ $u->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div>{{ $u->note }}</div>
                        @if ($u->author)
                            <div class="small text-muted">by {{ $u->author->name }}</div>
                        @endif

                        @if ($isStaff && $u->id === $lastUpdateId)
                            <form method="POST" action="{{ route('updates.update', $u) }}" class="mt-2">
                                @csrf @method('PUT')
                                <textarea name="note" rows="2" maxlength="1000" required class="form-control mb-2">{{ old('note', $u->note) }}</textarea>
                                <button type="submit" class="btn btn-sm btn-primary">Save note</button>
                            </form>
                            <form method="POST" action="{{ route('updates.destroy', $u) }}" class="mt-2"
                                  onsubmit="return confirm('Delete the latest update?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i> Delete latest update</button>
                            </form>
                        @endif
                    </li>
                @endforeach

                <li class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <strong>Booking created</strong>
                        <span class="text-muted small">{{ $booking->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    @if ($updates->isEmpty())
                        <div class="text-muted">Waiting for the laptop to be dropped off and checked in.</div>
                    @endif
                </li>
            </ul>
        </div>
    @endif
@endsection
