<?php


namespace Google\Service\AndroidProvisioningPartner;

class OperationPerDevice extends \Google\Model
{
  protected $claimType = PartnerClaim::class;
  protected $claimDataType = '';
  protected $resultType = PerDeviceStatusInBatch::class;
  protected $resultDataType = '';
  protected $unclaimType = PartnerUnclaim::class;
  protected $unclaimDataType = '';
  protected $updateMetadataType = UpdateMetadataArguments::class;
  protected $updateMetadataDataType = '';

  
  public function setClaim(PartnerClaim $claim)
  {
    $this->claim = $claim;
  }
  
  public function getClaim()
  {
    return $this->claim;
  }
  
  public function setResult(PerDeviceStatusInBatch $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setUnclaim(PartnerUnclaim $unclaim)
  {
    $this->unclaim = $unclaim;
  }
  
  public function getUnclaim()
  {
    return $this->unclaim;
  }
  
  public function setUpdateMetadata(UpdateMetadataArguments $updateMetadata)
  {
    $this->updateMetadata = $updateMetadata;
  }
  
  public function getUpdateMetadata()
  {
    return $this->updateMetadata;
  }
}


class_alias(OperationPerDevice::class, 'Google_Service_AndroidProvisioningPartner_OperationPerDevice');
