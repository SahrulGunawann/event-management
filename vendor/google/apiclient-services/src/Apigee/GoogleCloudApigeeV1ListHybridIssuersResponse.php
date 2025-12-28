<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListHybridIssuersResponse extends \Google\Collection
{
  protected $collection_key = 'issuers';
  protected $issuersType = GoogleCloudApigeeV1ServiceIssuersMapping::class;
  protected $issuersDataType = 'array';

  
  public function setIssuers($issuers)
  {
    $this->issuers = $issuers;
  }
  
  public function getIssuers()
  {
    return $this->issuers;
  }
}


class_alias(GoogleCloudApigeeV1ListHybridIssuersResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListHybridIssuersResponse');
