<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1TuneQaScorecardRevisionRequest extends \Google\Model
{
  
  public $filter;
  
  public $validateOnly;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1TuneQaScorecardRevisionRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1TuneQaScorecardRevisionRequest');
