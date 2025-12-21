<?php


namespace Google\Service\CloudFunctions;

class ListRuntimesResponse extends \Google\Collection
{
  protected $collection_key = 'runtimes';
  protected $runtimesType = Runtime::class;
  protected $runtimesDataType = 'array';

  
  public function setRuntimes($runtimes)
  {
    $this->runtimes = $runtimes;
  }
  
  public function getRuntimes()
  {
    return $this->runtimes;
  }
}


class_alias(ListRuntimesResponse::class, 'Google_Service_CloudFunctions_ListRuntimesResponse');
