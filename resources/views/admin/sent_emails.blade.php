@include('admin.header')

<div class="main-content">

    <div class="page-header">
        <div>
            <h1>Sent Emails</h1>
            <p class="text-muted mb-0">History of emails composed and sent from the admin panel.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.send.email') }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i> Compose Email
            </a>
            @if($emails->total() > 0)
                <form action="{{ route('admin.sent-emails.clear') }}" method="POST"
                      onsubmit="return confirm('Delete all sent emails?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash3 me-1"></i> Clear All
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:10px 16px;border-radius:6px;margin-bottom:20px;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <div class="table-header">
            <h5><i class="bi bi-envelope-check me-2"></i>Sent Email History</h5>
        </div>
        <div class="table-container">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>To</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Attachment</th>
                        <th>Sent By</th>
                        <th>Sent At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($emails as $email)
                        <tr>
                            <td>{{ ($emails->currentPage() - 1) * $emails->perPage() + $loop->iteration }}</td>
                            <td>{{ $email->recipient }}</td>
                            <td>{{ $email->subject }}</td>
                            <td>{{ Illuminate\Support\Str::limit($email->message, 50) }}</td>
                            <td>
                                @if($email->attachment_name)
                                    <i class="bi bi-paperclip me-1"></i>{{ $email->attachment_name }}
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                            <td>{{ $email->admin?->name ?? 'Admin' }}</td>
                            <td>{{ $email->created_at->format('d M Y, H:i') }}</td>
                            <td class="text-end">
                                <form action="{{ route('admin.sent-emails.destroy', $email) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this sent email?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No emails sent yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 15px 20px;">
            {{ $emails->links() }}
        </div>
    </div>

</div>

@include('admin.footer')
