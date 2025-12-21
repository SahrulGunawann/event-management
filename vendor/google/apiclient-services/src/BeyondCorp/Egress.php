<?php


namespace Google\Service\BeyondCorp;

class Egress extends \Google\Model
{
  protected $peeredVpcType = PeeredVpc::class;
  protected $peeredVpcDataType = '';

  
  public function setPeeredVpc(PeeredVpc $peeredVpc)
  {
    $this->peeredVpc = $peeredVpc;
  }
  
  public function getPeeredVpc()
  {
    return $this->peeredVpc;
  }
}


class_alias(Egress::class, 'Google_Service_BeyondCorp_Egress');
