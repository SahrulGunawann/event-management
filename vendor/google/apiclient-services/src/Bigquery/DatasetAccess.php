<?php


namespace Google\Service\Bigquery;

class DatasetAccess extends \Google\Model
{
  protected $conditionType = Expr::class;
  protected $conditionDataType = '';
  protected $datasetType = DatasetAccessEntry::class;
  protected $datasetDataType = '';
  
  public $domain;
  
  public $groupByEmail;
  
  public $iamMember;
  
  public $role;
  protected $routineType = RoutineReference::class;
  protected $routineDataType = '';
  
  public $specialGroup;
  
  public $userByEmail;
  protected $viewType = TableReference::class;
  protected $viewDataType = '';

  
  public function setCondition(Expr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDataset(DatasetAccessEntry $dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setGroupByEmail($groupByEmail)
  {
    $this->groupByEmail = $groupByEmail;
  }
  
  public function getGroupByEmail()
  {
    return $this->groupByEmail;
  }
  
  public function setIamMember($iamMember)
  {
    $this->iamMember = $iamMember;
  }
  
  public function getIamMember()
  {
    return $this->iamMember;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setRoutine(RoutineReference $routine)
  {
    $this->routine = $routine;
  }
  
  public function getRoutine()
  {
    return $this->routine;
  }
  
  public function setSpecialGroup($specialGroup)
  {
    $this->specialGroup = $specialGroup;
  }
  
  public function getSpecialGroup()
  {
    return $this->specialGroup;
  }
  
  public function setUserByEmail($userByEmail)
  {
    $this->userByEmail = $userByEmail;
  }
  
  public function getUserByEmail()
  {
    return $this->userByEmail;
  }
  
  public function setView(TableReference $view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(DatasetAccess::class, 'Google_Service_Bigquery_DatasetAccess');
