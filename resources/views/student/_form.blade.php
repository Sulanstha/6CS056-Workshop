<div class="form-group">
    <label for="name">Full Name</label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $student->name) }}"
        required>
    @error('name')
    <p class="error-message">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email</label>
    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email', $student->email) }}"
        required>
    @error('email')
    <p class="error-message">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="phone">Phone</label>
    <input
        type="text"
        id="phone"
        name="phone"
        value="{{ old('phone', $student->phone) }}">
    @error('phone')
    <p class="error-message">{{ $message }}</p>
    @enderror
</div>