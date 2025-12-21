<?php


namespace Google\Service\Docs;

class SuggestedBullet extends \Google\Model
{
  protected $bulletType = Bullet::class;
  protected $bulletDataType = '';
  protected $bulletSuggestionStateType = BulletSuggestionState::class;
  protected $bulletSuggestionStateDataType = '';

  
  public function setBullet(Bullet $bullet)
  {
    $this->bullet = $bullet;
  }
  
  public function getBullet()
  {
    return $this->bullet;
  }
  
  public function setBulletSuggestionState(BulletSuggestionState $bulletSuggestionState)
  {
    $this->bulletSuggestionState = $bulletSuggestionState;
  }
  
  public function getBulletSuggestionState()
  {
    return $this->bulletSuggestionState;
  }
}


class_alias(SuggestedBullet::class, 'Google_Service_Docs_SuggestedBullet');
