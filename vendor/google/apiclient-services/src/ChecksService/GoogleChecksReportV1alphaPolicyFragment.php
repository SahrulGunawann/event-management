<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaPolicyFragment extends \Google\Model
{
  
  public $htmlContent;
  
  public $sourceUri;

  
  public function setHtmlContent($htmlContent)
  {
    $this->htmlContent = $htmlContent;
  }
  
  public function getHtmlContent()
  {
    return $this->htmlContent;
  }
  
  public function setSourceUri($sourceUri)
  {
    $this->sourceUri = $sourceUri;
  }
  
  public function getSourceUri()
  {
    return $this->sourceUri;
  }
}


class_alias(GoogleChecksReportV1alphaPolicyFragment::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaPolicyFragment');
