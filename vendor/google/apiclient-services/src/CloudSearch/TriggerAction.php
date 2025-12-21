<?php


namespace Google\Service\CloudSearch;

class TriggerAction extends \Google\Model
{
  
  public $action;
  
  public $data;
  
  public $dataInt;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDataInt($dataInt)
  {
    $this->dataInt = $dataInt;
  }
  
  public function getDataInt()
  {
    return $this->dataInt;
  }
}


class_alias(TriggerAction::class, 'Google_Service_CloudSearch_TriggerAction');
