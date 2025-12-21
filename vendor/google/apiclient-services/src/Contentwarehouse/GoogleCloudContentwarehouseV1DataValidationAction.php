<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DataValidationAction extends \Google\Model
{
  
  public $conditions;

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
}


class_alias(GoogleCloudContentwarehouseV1DataValidationAction::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DataValidationAction');
