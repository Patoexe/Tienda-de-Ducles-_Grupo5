<?php
class EventDispatcher {
    private $listeners = [];

    public function addListener($eventName, $callback) {
        $this->listeners[$eventName][] = $callback;
    }

    public function dispatch($eventName, $data = null) {
        if (!empty($this->listeners[$eventName])) {
            foreach ($this->listeners[$eventName] as $listener) {
                call_user_func($listener, $data);
            }
        }
    }
}
