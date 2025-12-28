<?php


namespace Google\Service\DriveActivity;

class UserList extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = SingleUser::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(UserList::class, 'Google_Service_DriveActivity_UserList');
