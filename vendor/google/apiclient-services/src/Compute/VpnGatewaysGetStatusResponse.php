<?php


namespace Google\Service\Compute;

class VpnGatewaysGetStatusResponse extends \Google\Model
{
  protected $resultType = VpnGatewayStatus::class;
  protected $resultDataType = '';

  
  public function setResult(VpnGatewayStatus $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(VpnGatewaysGetStatusResponse::class, 'Google_Service_Compute_VpnGatewaysGetStatusResponse');
