<?php


namespace Google\Service\Compute;

class NatIpInfoResponse extends \Google\Collection
{
  protected $collection_key = 'result';
  protected $resultType = NatIpInfo::class;
  protected $resultDataType = 'array';

  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(NatIpInfoResponse::class, 'Google_Service_Compute_NatIpInfoResponse');
