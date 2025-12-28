<?php


namespace Google\Service\CloudAsset;

class DeniedAccess extends \Google\Collection
{
  protected $collection_key = 'denyDetails';
  protected $deniedAccessTupleType = GoogleCloudAssetV1DeniedAccessAccessTuple::class;
  protected $deniedAccessTupleDataType = '';
  protected $denyDetailsType = GoogleCloudAssetV1DeniedAccessDenyDetail::class;
  protected $denyDetailsDataType = 'array';

  
  public function setDeniedAccessTuple(GoogleCloudAssetV1DeniedAccessAccessTuple $deniedAccessTuple)
  {
    $this->deniedAccessTuple = $deniedAccessTuple;
  }
  
  public function getDeniedAccessTuple()
  {
    return $this->deniedAccessTuple;
  }
  
  public function setDenyDetails($denyDetails)
  {
    $this->denyDetails = $denyDetails;
  }
  
  public function getDenyDetails()
  {
    return $this->denyDetails;
  }
}


class_alias(DeniedAccess::class, 'Google_Service_CloudAsset_DeniedAccess');
