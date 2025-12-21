<?php


namespace Google\Service\Config;

class ListTerraformVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $terraformVersionsType = TerraformVersion::class;
  protected $terraformVersionsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTerraformVersions($terraformVersions)
  {
    $this->terraformVersions = $terraformVersions;
  }
  
  public function getTerraformVersions()
  {
    return $this->terraformVersions;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListTerraformVersionsResponse::class, 'Google_Service_Config_ListTerraformVersionsResponse');
