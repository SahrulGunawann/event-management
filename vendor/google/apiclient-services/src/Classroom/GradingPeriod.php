<?php


namespace Google\Service\Classroom;

class GradingPeriod extends \Google\Model
{
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  
  public $id;
  protected $startDateType = Date::class;
  protected $startDateDataType = '';
  
  public $title;

  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GradingPeriod::class, 'Google_Service_Classroom_GradingPeriod');
