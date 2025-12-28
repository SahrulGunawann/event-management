<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1beta1PackageDetails extends \Google\Model
{
  protected $installationType = Installation::class;
  protected $installationDataType = '';

  
  public function setInstallation(Installation $installation)
  {
    $this->installation = $installation;
  }
  
  public function getInstallation()
  {
    return $this->installation;
  }
}


class_alias(GrafeasV1beta1PackageDetails::class, 'Google_Service_ContainerAnalysis_GrafeasV1beta1PackageDetails');
