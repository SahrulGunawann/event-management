<?php


namespace Google\Service\CloudSearch;

class MessageReference extends \Google\Model
{
  protected $sourceInfoType = SourceMessageInfo::class;
  protected $sourceInfoDataType = '';

  
  public function setSourceInfo(SourceMessageInfo $sourceInfo)
  {
    $this->sourceInfo = $sourceInfo;
  }
  
  public function getSourceInfo()
  {
    return $this->sourceInfo;
  }
}


class_alias(MessageReference::class, 'Google_Service_CloudSearch_MessageReference');
