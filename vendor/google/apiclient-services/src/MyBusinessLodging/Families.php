<?php


namespace Google\Service\MyBusinessLodging;

class Families extends \Google\Model
{
  
  public const BABYSITTING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BABYSITTING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BABYSITTING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BABYSITTING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const KIDS_ACTIVITIES_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const KIDS_ACTIVITIES_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const KIDS_ACTIVITIES_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const KIDS_ACTIVITIES_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const KIDS_CLUB_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const KIDS_CLUB_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const KIDS_CLUB_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const KIDS_CLUB_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const KIDS_FRIENDLY_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const KIDS_FRIENDLY_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const KIDS_FRIENDLY_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const KIDS_FRIENDLY_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $babysitting;
  
  public $babysittingException;
  
  public $kidsActivities;
  
  public $kidsActivitiesException;
  
  public $kidsClub;
  
  public $kidsClubException;
  
  public $kidsFriendly;
  
  public $kidsFriendlyException;

  
  public function setBabysitting($babysitting)
  {
    $this->babysitting = $babysitting;
  }
  
  public function getBabysitting()
  {
    return $this->babysitting;
  }
  
  public function setBabysittingException($babysittingException)
  {
    $this->babysittingException = $babysittingException;
  }
  
  public function getBabysittingException()
  {
    return $this->babysittingException;
  }
  
  public function setKidsActivities($kidsActivities)
  {
    $this->kidsActivities = $kidsActivities;
  }
  
  public function getKidsActivities()
  {
    return $this->kidsActivities;
  }
  
  public function setKidsActivitiesException($kidsActivitiesException)
  {
    $this->kidsActivitiesException = $kidsActivitiesException;
  }
  
  public function getKidsActivitiesException()
  {
    return $this->kidsActivitiesException;
  }
  
  public function setKidsClub($kidsClub)
  {
    $this->kidsClub = $kidsClub;
  }
  
  public function getKidsClub()
  {
    return $this->kidsClub;
  }
  
  public function setKidsClubException($kidsClubException)
  {
    $this->kidsClubException = $kidsClubException;
  }
  
  public function getKidsClubException()
  {
    return $this->kidsClubException;
  }
  
  public function setKidsFriendly($kidsFriendly)
  {
    $this->kidsFriendly = $kidsFriendly;
  }
  
  public function getKidsFriendly()
  {
    return $this->kidsFriendly;
  }
  
  public function setKidsFriendlyException($kidsFriendlyException)
  {
    $this->kidsFriendlyException = $kidsFriendlyException;
  }
  
  public function getKidsFriendlyException()
  {
    return $this->kidsFriendlyException;
  }
}


class_alias(Families::class, 'Google_Service_MyBusinessLodging_Families');
