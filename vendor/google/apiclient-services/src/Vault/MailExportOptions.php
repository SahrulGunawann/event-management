<?php


namespace Google\Service\Vault;

class MailExportOptions extends \Google\Model
{
  
  public const EXPORT_FORMAT_EXPORT_FORMAT_UNSPECIFIED = 'EXPORT_FORMAT_UNSPECIFIED';
  
  public const EXPORT_FORMAT_MBOX = 'MBOX';
  
  public const EXPORT_FORMAT_PST = 'PST';
  
  public const EXPORT_FORMAT_ICS = 'ICS';
  
  public const EXPORT_FORMAT_XML = 'XML';
  
  public $exportFormat;
  
  public $exportLinkedDriveFiles;
  
  public $showConfidentialModeContent;
  
  public $useNewExport;

  
  public function setExportFormat($exportFormat)
  {
    $this->exportFormat = $exportFormat;
  }
  
  public function getExportFormat()
  {
    return $this->exportFormat;
  }
  
  public function setExportLinkedDriveFiles($exportLinkedDriveFiles)
  {
    $this->exportLinkedDriveFiles = $exportLinkedDriveFiles;
  }
  
  public function getExportLinkedDriveFiles()
  {
    return $this->exportLinkedDriveFiles;
  }
  
  public function setShowConfidentialModeContent($showConfidentialModeContent)
  {
    $this->showConfidentialModeContent = $showConfidentialModeContent;
  }
  
  public function getShowConfidentialModeContent()
  {
    return $this->showConfidentialModeContent;
  }
  
  public function setUseNewExport($useNewExport)
  {
    $this->useNewExport = $useNewExport;
  }
  
  public function getUseNewExport()
  {
    return $this->useNewExport;
  }
}


class_alias(MailExportOptions::class, 'Google_Service_Vault_MailExportOptions');
