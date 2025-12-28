<?php


namespace Google\Service\AndroidPublisher;

class SplitApkMetadata extends \Google\Model
{
  
  public $isMasterSplit;
  
  public $splitId;

  
  public function setIsMasterSplit($isMasterSplit)
  {
    $this->isMasterSplit = $isMasterSplit;
  }
  
  public function getIsMasterSplit()
  {
    return $this->isMasterSplit;
  }
  
  public function setSplitId($splitId)
  {
    $this->splitId = $splitId;
  }
  
  public function getSplitId()
  {
    return $this->splitId;
  }
}


class_alias(SplitApkMetadata::class, 'Google_Service_AndroidPublisher_SplitApkMetadata');
