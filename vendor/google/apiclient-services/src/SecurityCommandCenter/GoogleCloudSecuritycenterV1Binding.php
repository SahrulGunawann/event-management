<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1Binding extends \Google\Collection
{
  protected $collection_key = 'subjects';
  
  public $name;
  
  public $ns;
  protected $roleType = Role::class;
  protected $roleDataType = '';
  protected $subjectsType = Subject::class;
  protected $subjectsDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNs($ns)
  {
    $this->ns = $ns;
  }
  
  public function getNs()
  {
    return $this->ns;
  }
  
  public function setRole(Role $role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setSubjects($subjects)
  {
    $this->subjects = $subjects;
  }
  
  public function getSubjects()
  {
    return $this->subjects;
  }
}


class_alias(GoogleCloudSecuritycenterV1Binding::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1Binding');
