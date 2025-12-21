<?php


namespace Google\Service\Gmail;

class Filter extends \Google\Model
{
  protected $actionType = FilterAction::class;
  protected $actionDataType = '';
  protected $criteriaType = FilterCriteria::class;
  protected $criteriaDataType = '';
  
  public $id;

  
  public function setAction(FilterAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCriteria(FilterCriteria $criteria)
  {
    $this->criteria = $criteria;
  }
  
  public function getCriteria()
  {
    return $this->criteria;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(Filter::class, 'Google_Service_Gmail_Filter');
