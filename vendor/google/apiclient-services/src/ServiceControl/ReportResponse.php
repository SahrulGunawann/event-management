<?php


namespace Google\Service\ServiceControl;

class ReportResponse extends \Google\Model
{
  
  public $extensions;

  
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
}


class_alias(ReportResponse::class, 'Google_Service_ServiceControl_ReportResponse');
