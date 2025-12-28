<?php


namespace Google\Service\NetworkServices;

class EndpointMatcherMetadataLabelMatcherMetadataLabels extends \Google\Model
{
  
  public $labelName;
  
  public $labelValue;

  
  public function setLabelName($labelName)
  {
    $this->labelName = $labelName;
  }
  
  public function getLabelName()
  {
    return $this->labelName;
  }
  
  public function setLabelValue($labelValue)
  {
    $this->labelValue = $labelValue;
  }
  
  public function getLabelValue()
  {
    return $this->labelValue;
  }
}


class_alias(EndpointMatcherMetadataLabelMatcherMetadataLabels::class, 'Google_Service_NetworkServices_EndpointMatcherMetadataLabelMatcherMetadataLabels');
