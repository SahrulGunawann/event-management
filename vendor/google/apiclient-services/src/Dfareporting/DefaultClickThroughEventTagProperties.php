<?php


namespace Google\Service\Dfareporting;

class DefaultClickThroughEventTagProperties extends \Google\Model
{
  
  public $defaultClickThroughEventTagId;
  
  public $overrideInheritedEventTag;

  
  public function setDefaultClickThroughEventTagId($defaultClickThroughEventTagId)
  {
    $this->defaultClickThroughEventTagId = $defaultClickThroughEventTagId;
  }
  
  public function getDefaultClickThroughEventTagId()
  {
    return $this->defaultClickThroughEventTagId;
  }
  
  public function setOverrideInheritedEventTag($overrideInheritedEventTag)
  {
    $this->overrideInheritedEventTag = $overrideInheritedEventTag;
  }
  
  public function getOverrideInheritedEventTag()
  {
    return $this->overrideInheritedEventTag;
  }
}


class_alias(DefaultClickThroughEventTagProperties::class, 'Google_Service_Dfareporting_DefaultClickThroughEventTagProperties');
