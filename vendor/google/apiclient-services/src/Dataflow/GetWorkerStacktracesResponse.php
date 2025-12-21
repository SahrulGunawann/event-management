<?php


namespace Google\Service\Dataflow;

class GetWorkerStacktracesResponse extends \Google\Collection
{
  protected $collection_key = 'sdks';
  protected $sdksType = Sdk::class;
  protected $sdksDataType = 'array';

  
  public function setSdks($sdks)
  {
    $this->sdks = $sdks;
  }
  
  public function getSdks()
  {
    return $this->sdks;
  }
}


class_alias(GetWorkerStacktracesResponse::class, 'Google_Service_Dataflow_GetWorkerStacktracesResponse');
