@extends('layouts.landing')
@section('content')
    <x-page-head :title="$title" text="Have a question about a tour or a booking? Send us a message." />
    <section class="padding-medium">
        <div class="container">
            

            <div class="panel prose">
                

                @if (session('message_sent'))
                    <div class="alert alert-success" role="alert"><strong>Thank you!</strong> Your message has been sent successfully. We'll reply soon!</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <!-- Contact Form -->
                <form id="contactForm" action="{{ url('contact') }}" method="POST">
                    @csrf

                    <div class="row g-4">

                        <!-- Name -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required
                                placeholder="John Doe">
                            <div class="invalid-feedback">Please enter your name.</div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address <span
                                    class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required
                                placeholder="john@example.com">
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>

                        <!-- Phone (optional) -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}"
                                placeholder="+1 234 567 8900">
                        </div>

                        <!-- Tour / Subject -->
                        <div class="col-md-6">
                            <label for="subject" class="form-label">Tour or Subject <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="" @selected(!old('subject')) disabled>Choose one...</option>
                                @foreach (\App\Models\ContactMessage::SUBJECTS as $subject)
                                    <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Please select a subject.</div>
                        </div>

                        <!-- Message -->
                        <div class="col-12">
                            <label for="message" class="form-label">Your Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="6" required
                                placeholder="Tell us how we can help you...">{{ old('message') }}</textarea>
                            <div class="invalid-feedback">Please write your message.</div>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                Send Message
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
