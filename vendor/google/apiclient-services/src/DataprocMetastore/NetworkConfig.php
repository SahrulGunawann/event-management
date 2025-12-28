<?php


namespace Google\Service\DataprocMetastore;

class NetworkConfig extends \Google\Collection
{
  protected $collection_key = 'consumers';
  protected $consumersType = Consumer::class;
  protected $consumersDataType = 'array';

  
  public function setConsumers($consumers)
  {
    $this->consumers = $consumers;
  }
  
  public function getConsumers()
  {
    return $this->consumers;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_DataprocMetastore_NetworkConfig');
