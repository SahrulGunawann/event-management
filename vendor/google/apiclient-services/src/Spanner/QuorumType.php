<?php


namespace Google\Service\Spanner;

class QuorumType extends \Google\Model
{
  protected $dualRegionType = DualRegionQuorum::class;
  protected $dualRegionDataType = '';
  protected $singleRegionType = SingleRegionQuorum::class;
  protected $singleRegionDataType = '';

  
  public function setDualRegion(DualRegionQuorum $dualRegion)
  {
    $this->dualRegion = $dualRegion;
  }
  
  public function getDualRegion()
  {
    return $this->dualRegion;
  }
  
  public function setSingleRegion(SingleRegionQuorum $singleRegion)
  {
    $this->singleRegion = $singleRegion;
  }
  
  public function getSingleRegion()
  {
    return $this->singleRegion;
  }
}


class_alias(QuorumType::class, 'Google_Service_Spanner_QuorumType');
