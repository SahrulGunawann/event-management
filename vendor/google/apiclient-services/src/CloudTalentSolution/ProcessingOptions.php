<?php


namespace Google\Service\CloudTalentSolution;

class ProcessingOptions extends \Google\Model
{
  
  public const HTML_SANITIZATION_HTML_SANITIZATION_UNSPECIFIED = 'HTML_SANITIZATION_UNSPECIFIED';
  
  public const HTML_SANITIZATION_HTML_SANITIZATION_DISABLED = 'HTML_SANITIZATION_DISABLED';
  
  public const HTML_SANITIZATION_SIMPLE_FORMATTING_ONLY = 'SIMPLE_FORMATTING_ONLY';
  
  public $disableStreetAddressResolution;
  
  public $htmlSanitization;

  
  public function setDisableStreetAddressResolution($disableStreetAddressResolution)
  {
    $this->disableStreetAddressResolution = $disableStreetAddressResolution;
  }
  
  public function getDisableStreetAddressResolution()
  {
    return $this->disableStreetAddressResolution;
  }
  
  public function setHtmlSanitization($htmlSanitization)
  {
    $this->htmlSanitization = $htmlSanitization;
  }
  
  public function getHtmlSanitization()
  {
    return $this->htmlSanitization;
  }
}


class_alias(ProcessingOptions::class, 'Google_Service_CloudTalentSolution_ProcessingOptions');
