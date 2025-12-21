<?php


namespace Google\Service\SecurityPosture;

class CreateIaCValidationReportRequest extends \Google\Model
{
  protected $iacType = IaC::class;
  protected $iacDataType = '';

  
  public function setIac(IaC $iac)
  {
    $this->iac = $iac;
  }
  
  public function getIac()
  {
    return $this->iac;
  }
}


class_alias(CreateIaCValidationReportRequest::class, 'Google_Service_SecurityPosture_CreateIaCValidationReportRequest');
