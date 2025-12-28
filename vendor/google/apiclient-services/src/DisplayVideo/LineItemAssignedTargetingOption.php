<?php


namespace Google\Service\DisplayVideo;

class LineItemAssignedTargetingOption extends \Google\Model
{
  protected $assignedTargetingOptionType = AssignedTargetingOption::class;
  protected $assignedTargetingOptionDataType = '';
  
  public $lineItemId;

  
  public function setAssignedTargetingOption(AssignedTargetingOption $assignedTargetingOption)
  {
    $this->assignedTargetingOption = $assignedTargetingOption;
  }
  
  public function getAssignedTargetingOption()
  {
    return $this->assignedTargetingOption;
  }
  
  public function setLineItemId($lineItemId)
  {
    $this->lineItemId = $lineItemId;
  }
  
  public function getLineItemId()
  {
    return $this->lineItemId;
  }
}


class_alias(LineItemAssignedTargetingOption::class, 'Google_Service_DisplayVideo_LineItemAssignedTargetingOption');
