<?php


namespace Google\Service\AndroidManagement;

class PersistentPreferredActivity extends \Google\Collection
{
  protected $collection_key = 'categories';
  
  public $actions;
  
  public $categories;
  
  public $receiverActivity;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setReceiverActivity($receiverActivity)
  {
    $this->receiverActivity = $receiverActivity;
  }
  
  public function getReceiverActivity()
  {
    return $this->receiverActivity;
  }
}


class_alias(PersistentPreferredActivity::class, 'Google_Service_AndroidManagement_PersistentPreferredActivity');
