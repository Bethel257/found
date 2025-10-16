<div>
    <form wire:submit="loginUser">
        <input type="email" placeholder="User@gmail.com" wire:model="email_address" id="email_address">
        <input type="password" placeholder="************" wire:model="password" id="password">
        <button type="submit">Login</button>
    </form>
</div>