<?php
class flow {
    
    public $user_id;
    public $type;
    public $description;
    public $amount;

    public function __construct($user_id, $type, $description, $amount) {
        $this->user_id = $user_id;
        $this->type = $type;           
        $this->description = $description;
        $this->amount = $amount;
        
    }
}
?>


