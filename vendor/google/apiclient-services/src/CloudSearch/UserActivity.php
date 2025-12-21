<?php


namespace Google\Service\CloudSearch;

class UserActivity extends \Google\Model
{
  protected $queryActivityType = QueryActivity::class;
  protected $queryActivityDataType = '';

  
  public function setQueryActivity(QueryActivity $queryActivity)
  {
    $this->queryActivity = $queryActivity;
  }
  
  public function getQueryActivity()
  {
    return $this->queryActivity;
  }
}


class_alias(UserActivity::class, 'Google_Service_CloudSearch_UserActivity');
