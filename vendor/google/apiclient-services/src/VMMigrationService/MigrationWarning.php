<?php


namespace Google\Service\VMMigrationService;

class MigrationWarning extends \Google\Collection
{
  
  public const CODE_WARNING_CODE_UNSPECIFIED = 'WARNING_CODE_UNSPECIFIED';
  
  public const CODE_ADAPTATION_WARNING = 'ADAPTATION_WARNING';
  protected $collection_key = 'helpLinks';
  protected $actionItemType = LocalizedMessage::class;
  protected $actionItemDataType = '';
  
  public $code;
  protected $helpLinksType = Link::class;
  protected $helpLinksDataType = 'array';
  protected $warningMessageType = LocalizedMessage::class;
  protected $warningMessageDataType = '';
  
  public $warningTime;

  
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
  
  public function setHelpLinks($helpLinks)
  {
    $this->helpLinks = $helpLinks;
  }
  
  public function getHelpLinks()
  {
    return $this->helpLinks;
  }
  
  public function setWarningMessage(LocalizedMessage $warningMessage)
  {
    $this->warningMessage = $warningMessage;
  }
  
  public function getWarningMessage()
  {
    return $this->warningMessage;
  }
  
  public function setWarningTime($warningTime)
  {
    $this->warningTime = $warningTime;
  }
  
  public function getWarningTime()
  {
    return $this->warningTime;
  }
}


class_alias(MigrationWarning::class, 'Google_Service_VMMigrationService_MigrationWarning');
