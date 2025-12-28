<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListExportsResponse extends \Google\Collection
{
  protected $collection_key = 'exports';
  protected $exportsType = GoogleCloudApigeeV1Export::class;
  protected $exportsDataType = 'array';

  
  public function setExports($exports)
  {
    $this->exports = $exports;
  }
  
  public function getExports()
  {
    return $this->exports;
  }
}


class_alias(GoogleCloudApigeeV1ListExportsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListExportsResponse');
