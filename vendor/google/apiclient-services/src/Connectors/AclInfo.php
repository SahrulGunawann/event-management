<?php


namespace Google\Service\Connectors;

class AclInfo extends \Google\Collection
{
  protected $collection_key = 'readers';
  protected $readersType = Readers::class;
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


class_alias(AclInfo::class, 'Google_Service_Connectors_AclInfo');
