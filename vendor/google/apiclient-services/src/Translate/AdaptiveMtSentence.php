<?php


namespace Google\Service\Translate;

class AdaptiveMtSentence extends \Google\Model
{
  
  public $createTime;
  
  public $name;
  
  public $sourceSentence;
  
  public $targetSentence;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceSentence($sourceSentence)
  {
    $this->sourceSentence = $sourceSentence;
  }
  
  public function getSourceSentence()
  {
    return $this->sourceSentence;
  }
  
  public function setTargetSentence($targetSentence)
  {
    $this->targetSentence = $targetSentence;
  }
  
  public function getTargetSentence()
  {
    return $this->targetSentence;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(AdaptiveMtSentence::class, 'Google_Service_Translate_AdaptiveMtSentence');
