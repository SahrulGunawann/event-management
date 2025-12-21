<?php


namespace Google\Service\Speech;

class PhraseSet extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETED = 'DELETED';
  protected $collection_key = 'phrases';
  
  public $annotations;
  
  public $boost;
  
  public $deleteTime;
  
  public $displayName;
  
  public $etag;
  
  public $expireTime;
  
  public $kmsKeyName;
  
  public $kmsKeyVersionName;
  
  public $name;
  protected $phrasesType = Phrase::class;
  protected $phrasesDataType = 'array';
  
  public $reconciling;
  
  public $state;
  
  public $uid;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBoost($boost)
  {
    $this->boost = $boost;
  }
  
  public function getBoost()
  {
    return $this->boost;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setKmsKeyVersionName($kmsKeyVersionName)
  {
    $this->kmsKeyVersionName = $kmsKeyVersionName;
  }
  
  public function getKmsKeyVersionName()
  {
    return $this->kmsKeyVersionName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhrases($phrases)
  {
    $this->phrases = $phrases;
  }
  
  public function getPhrases()
  {
    return $this->phrases;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(PhraseSet::class, 'Google_Service_Speech_PhraseSet');
