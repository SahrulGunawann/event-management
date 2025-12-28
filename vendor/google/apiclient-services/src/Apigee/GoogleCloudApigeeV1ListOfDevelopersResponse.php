<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListOfDevelopersResponse extends \Google\Collection
{
  protected $collection_key = 'developer';
  protected $developerType = GoogleCloudApigeeV1Developer::class;
  protected $developerDataType = 'array';

  
  public function setDeveloper($developer)
  {
    $this->developer = $developer;
  }
  
  public function getDeveloper()
  {
    return $this->developer;
  }
}


class_alias(GoogleCloudApigeeV1ListOfDevelopersResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListOfDevelopersResponse');
