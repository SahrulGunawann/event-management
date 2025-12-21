<?php


namespace Google\Service\Firestore;

class ListenRequest extends \Google\Model
{
  protected $addTargetType = Target::class;
  protected $addTargetDataType = '';
  
  public $labels;
  
  public $removeTarget;

  
  public function setAddTarget(Target $addTarget)
  {
    $this->addTarget = $addTarget;
  }
  
  public function getAddTarget()
  {
    return $this->addTarget;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setRemoveTarget($removeTarget)
  {
    $this->removeTarget = $removeTarget;
  }
  
  public function getRemoveTarget()
  {
    return $this->removeTarget;
  }
}


class_alias(ListenRequest::class, 'Google_Service_Firestore_ListenRequest');
