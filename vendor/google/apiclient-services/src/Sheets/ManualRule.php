<?php


namespace Google\Service\Sheets;

class ManualRule extends \Google\Collection
{
  protected $collection_key = 'groups';
  protected $groupsType = ManualRuleGroup::class;
  protected $groupsDataType = 'array';

  
  public function setGroups($groups)
  {
    $this->groups = $groups;
  }
  
  public function getGroups()
  {
    return $this->groups;
  }
}


class_alias(ManualRule::class, 'Google_Service_Sheets_ManualRule');
