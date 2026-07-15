@props(['title' => ''])

<div class="card-container">
    @if($title)
        <h3 style="margin-top:0; color:#1e40af; border-bottom: 1px solid #e5e7eb; padding-bottom: 8px;">
            {{ $title }}
        </h3>
    @endif
    <div>
        {{ $slot }}
    </div>
</div>
