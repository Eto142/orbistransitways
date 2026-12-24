@include('admin.header')

<div class="main-content">

    <div class="page-header">
        <div>
            <h1>Send Email</h1>
            <p class="text-muted mb-0">Compose and send emails to customers or partners.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.sent-emails') }}" class="btn btn-outline-primary">
                <i class="bi bi-clock-history me-1"></i> Sent Emails
            </a>
        </div>
    </div>

    <div class="stat-card" style="padding: 28px;">

        @if(session('success'))
            <div style="background:#d4edda;color:#155724;padding:10px 16px;border-radius:6px;margin-bottom:20px;">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background:#f8d7da;color:#721c24;padding:10px 16px;border-radius:6px;margin-bottom:20px;">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.send.email.post') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">

                <div class="col-lg-6">
                    <label class="form-label fw-semibold">Recipient Email</label>
                    <input type="email" name="to" value="{{ old('to') }}" required
                           class="form-control form-control-lg" placeholder="customer@email.com">
                    @error('to') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-lg-6">
                    <label class="form-label fw-semibold">Subject</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" required
                           class="form-control form-control-lg" placeholder="Email subject">
                    @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Message</label>
                    <textarea name="message" rows="7" required
                              class="form-control" placeholder="Write your message...">{{ old('message') }}</textarea>
                    @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-12">
                    <label for="attachment" class="form-label fw-semibold">Attachment (optional)</label>
                    <input type="file" id="attachment" name="attachment" class="form-control">
                    <small class="text-muted">Maximum file size: 10 MB.</small>
                    @error('attachment') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success btn-lg px-5">
                        <i class="bi bi-send me-2"></i> Send Email
                    </button>
                </div>

            </div>
        </form>

    </div>

</div>

@include('admin.footer')
