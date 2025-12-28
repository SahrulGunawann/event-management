<?php


namespace Google\Service\DataFusion;

class DataResidencyAugmentedView extends \Google\Collection
{
  protected $collection_key = 'tpIds';
  
  public $crGopoGuris;
  
  public $crGopoPrefixes;
  protected $serviceDataType = ServiceData::class;
  protected $serviceDataDataType = '';
  
  public $tpIds;

  
  public function setCrGopoGuris($crGopoGuris)
  {
    $this->crGopoGuris = $crGopoGuris;
  }
  
  public function getCrGopoGuris()
  {
    return $this->crGopoGuris;
  }
  
  public function setCrGopoPrefixes($crGopoPrefixes)
  {
    $this->crGopoPrefixes = $crGopoPrefixes;
  }
  
  public function getCrGopoPrefixes()
  {
    return $this->crGopoPrefixes;
  }
  
  public function setServiceData(ServiceData $serviceData)
  {
    $this->serviceData = $serviceData;
  }
  
  public function getServiceData()
  {
    return $this->serviceData;
  }
  
  public function setTpIds($tpIds)
  {
    $this->tpIds = $tpIds;
  }
  
  public function getTpIds()
  {
    return $this->tpIds;
  }
}


class_alias(DataResidencyAugmentedView::class, 'Google_Service_DataFusion_DataResidencyAugmentedView');
