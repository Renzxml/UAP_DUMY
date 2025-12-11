<?php
class HomeController {
    public function index() {
        header("Location: /alumni/public/?url=welcome");
        exit;
    }
}
