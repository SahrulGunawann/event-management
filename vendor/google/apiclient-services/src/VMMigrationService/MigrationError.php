<?php


namespace Google\Service\VMMigrationService;

class MigrationError extends \Google\Collection
{
  
  public const CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const CODE_UNKNOWN_ERROR = 'UNKNOWN_ERROR';
  
  public const CODE_SOURCE_VALIDATION_ERROR = 'SOURCE_VALIDATION_ERROR';
  
  public const CODE_SOURCE_REPLICATION_ERROR = 'SOURCE_REPLICATION_ERROR';
  
  public const CODE_TARGET_REPLICATION_ERROR = 'TARGET_REPLICATION_ERROR';
  
  public const CODE_OS_ADAPTATION_ERROR = 'OS_ADAPTATION_ERROR';
  
  public const CODE_CLONE_ERROR = 'CLONE_ERROR';
  
  public const CODE_CUTOVER_ERROR = 'CUTOVER_ERROR';
  
  public const CODE_UTILIZATION_REPORT_ERROR = 'UTILIZATION_REPORT_ERROR';
  
  public const CODE_APPLIANCE_UPGRADE_ERROR = 'APPLIANCE_UPGRADE_ERROR';
  
  public const CODE_IMAGE_IMPORT_ERROR = 'IMAGE_IMPORT_ERROR';
  
  public const CODE_DISK_MIGRATION_ERROR = 'DISK_MIGRATION_ERROR';
  protected $collection_key = 'helpLinks';
  protected $actionItemType = LocalizedMessage::class;
  protected $actionItemDataType = '';
  
  public $code;
  protected $errorMessageType = LocalizedMessage::class;
  protected $errorMessageDataType = '';
  
  public $errorTime;
  protected $helpLinksType = Link::class;
  protected $helpLinksDataType = 'array';

  
  public function setActionItem(LocalizedMessage $actionItem)
  {
    $this->actionItem = $actionItem;
  }
  
  public function getActionItem()
  {
    return $this->actionItem;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setErrorMessage(LocalizedMessage $errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setErrorTime($errorTime)
  {
    $this->errorTime = $errorTime;
  }
  
  public function getErrorTime()
  {
    return $this->errorTime;
  }
  
  public function setHelpLinks($helpLinks)
  {
    $this->helpLinks = $helpLinks;
  }
  
  public function getHelpLinks()
  {
    return $this->helpLinks;
  }
}


class_alias(MigrationError::class, 'Google_Service_VMMigrationService_MigrationError');
