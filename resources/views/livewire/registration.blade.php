<div>
    <form wire:submit="registerUser">
        <input type="text" placeholder="Username" wire:model="fullname" id="fullname">
        <input type="email" placeholder="User@gmail.com" id="email_address" wire:model="email_address">
        <input type="password" placeholder="************" wire:model="password" id="password">
        <button type="submit">Register</button>
    </form>
</div>
