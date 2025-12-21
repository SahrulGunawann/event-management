<?php


namespace Google\Service\Compute;

class FutureReservationStatusSpecificSKUProperties extends \Google\Model
{
  
  public $sourceInstanceTemplateId;

  
  public function setSourceInstanceTemplateId($sourceInstanceTemplateId)
  {
    $this->sourceInstanceTemplateId = $sourceInstanceTemplateId;
  }
  
  public function getSourceInstanceTemplateId()
  {
    return $this->sourceInstanceTemplateId;
  }
}


class_alias(FutureReservationStatusSpecificSKUProperties::class, 'Google_Service_Compute_FutureReservationStatusSpecificSKUProperties');
