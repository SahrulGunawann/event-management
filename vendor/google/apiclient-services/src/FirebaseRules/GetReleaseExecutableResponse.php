<?php


namespace Google\Service\FirebaseRules;

class GetReleaseExecutableResponse extends \Google\Model
{
  
  public const EXECUTABLE_VERSION_RELEASE_EXECUTABLE_VERSION_UNSPECIFIED = 'RELEASE_EXECUTABLE_VERSION_UNSPECIFIED';
  
  public const EXECUTABLE_VERSION_FIREBASE_RULES_EXECUTABLE_V1 = 'FIREBASE_RULES_EXECUTABLE_V1';
  
  public const EXECUTABLE_VERSION_FIREBASE_RULES_EXECUTABLE_V2 = 'FIREBASE_RULES_EXECUTABLE_V2';
  
  public const LANGUAGE_LANGUAGE_UNSPECIFIED = 'LANGUAGE_UNSPECIFIED';
  
  public const LANGUAGE_FIREBASE_RULES = 'FIREBASE_RULES';
  
  public const LANGUAGE_EVENT_FLOW_TRIGGERS = 'EVENT_FLOW_TRIGGERS';
  
  public $executable;
  
  public $executableVersion;
  
  public $language;
  
  public $rulesetName;
  
  public $syncTime;
  
  public $updateTime;

  
  public function setExecutable($executable)
  {
    $this->executable = $executable;
  }
  
  public function getExecutable()
  {
    return $this->executable;
  }
  
  public function setExecutableVersion($executableVersion)
  {
    $this->executableVersion = $executableVersion;
  }
  
  public function getExecutableVersion()
  {
    return $this->executableVersion;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setRulesetName($rulesetName)
  {
    $this->rulesetName = $rulesetName;
  }
  
  public function getRulesetName()
  {
    return $this->rulesetName;
  }
  
  public function setSyncTime($syncTime)
  {
    $this->syncTime = $syncTime;
  }
  
  public function getSyncTime()
  {
    return $this->syncTime;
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


class_alias(GetReleaseExecutableResponse::class, 'Google_Service_FirebaseRules_GetReleaseExecutableResponse');
