<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListCustomReportsResponse extends \Google\Collection
{
  protected $collection_key = 'qualifier';
  protected $qualifierType = GoogleCloudApigeeV1CustomReport::class;
  protected $qualifierDataType = 'array';

  
  public function setQualifier($qualifier)
  {
    $this->qualifier = $qualifier;
  }
  
  public function getQualifier()
  {
    return $this->qualifier;
  }
}


class_alias(GoogleCloudApigeeV1ListCustomReportsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListCustomReportsResponse');
