<?php


namespace Google\Service\CloudHealthcare;

class QueryAccessibleDataRequest extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudHealthcareV1ConsentGcsDestination::class;
  protected $gcsDestinationDataType = '';
  
  public $requestAttributes;
  
  public $resourceAttributes;

  
  public function setGcsDestination(GoogleCloudHealthcareV1ConsentGcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setRequestAttributes($requestAttributes)
  {
    $this->requestAttributes = $requestAttributes;
  }
  
  public function getRequestAttributes()
  {
    return $this->requestAttributes;
  }
  
  public function setResourceAttributes($resourceAttributes)
  {
    $this->resourceAttributes = $resourceAttributes;
  }
  
  public function getResourceAttributes()
  {
    return $this->resourceAttributes;
  }
}


class_alias(QueryAccessibleDataRequest::class, 'Google_Service_CloudHealthcare_QueryAccessibleDataRequest');
