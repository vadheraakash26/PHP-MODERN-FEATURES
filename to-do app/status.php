<?php
enum status: string
{
    case pending = "pending";
    case doing = "doing";
    case done = "done";
    public function label(): ?string
    {
        return match ($this) {
            status::pending => "pending",
            status::doing => "doing",
            status::done => "done",
        };
    }
}

