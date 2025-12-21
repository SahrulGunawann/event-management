<?php


namespace Google\Service\Vault;

class HangoutsChatExportOptions extends \Google\Model
{
  
  public const EXPORT_FORMAT_EXPORT_FORMAT_UNSPECIFIED = 'EXPORT_FORMAT_UNSPECIFIED';
  
  public const EXPORT_FORMAT_MBOX = 'MBOX';
  
  public const EXPORT_FORMAT_PST = 'PST';
  
  public const EXPORT_FORMAT_ICS = 'ICS';
  
  public const EXPORT_FORMAT_XML = 'XML';
  
  public $exportFormat;

  
  public function setExportFormat($exportFormat)
  {
    $this->exportFormat = $exportFormat;
  }
  
  public function getExportFormat()
  {
    return $this->exportFormat;
  }
}


class_alias(HangoutsChatExportOptions::class, 'Google_Service_Vault_HangoutsChatExportOptions');
