<?php

namespace Culturama\src\Presentation\Controller;

interface Controller
{
    public function index(): void;

    public function store(): void;

    public function update(): void;

    public function destroy(): void;
}