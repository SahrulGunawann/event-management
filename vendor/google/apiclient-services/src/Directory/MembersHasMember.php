<?php


namespace Google\Service\Directory;

class MembersHasMember extends \Google\Model
{
  
  public $isMember;

  
  public function setIsMember($isMember)
  {
    $this->isMember = $isMember;
  }
  
  public function getIsMember()
  {
    return $this->isMember;
  }
}


class_alias(MembersHasMember::class, 'Google_Service_Directory_MembersHasMember');
