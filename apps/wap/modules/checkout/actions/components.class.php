<?php
/**
 * Checkout components
 * 
 * No redirection nor database manipulation ( insert, update, delete ) here
 * 
 */
class newsComponents extends sfComponents
{

  public function executeNewsCategoryPromotion()
  {
      $this->category = GpNewsCategoryTable::getInstance()->getNewsCategoryPromotion();
  }

}
