<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1DocumentAclInfo extends \Google\Collection
{
  protected $collection_key = 'readers';
  protected $readersType = GoogleCloudDiscoveryengineV1DocumentAclInfoAccessRestriction::class;
  protected $readersDataType = 'array';

  
  public function setReaders($readers)
  {
    $this->readers = $readers;
  }
  
  public function getReaders()
  {
    return $this->readers;
  }
}


class_alias(GoogleCloudDiscoveryengineV1DocumentAclInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1DocumentAclInfo');
