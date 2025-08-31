<?php

class plural
{
    //variable to hold the list of items
    public $items = array();
    
    
   public function add($primary_key, $item)
   {
   
       $this->items[$primary_key] = $item;
   }
   
    public function remove($primary_key){
        
        if(isset($this->items[$primary_key]))
        {
        
          unset ($this->items[$primaryKey]);  
        }
       
   }
   
    public function count()
     {
  
      return count($this->items);
       
     }


}

?>
