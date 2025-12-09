<?php

namespace Drupal\db_lottery_subscription;

use Drupal\Core\Entity\Sql\SqlContentEntityStorage;

class LotterySubscriptionStorage  extends SqlContentEntityStorage {
    public function loadCurrentSubscriptionForUser(int $lottery_id, int $user_id) {
        $query = $this->getQuery()
            ->condition('status', 1)
            ->condition('lottery', $lottery_id)
            ->condition('uid', $user_id)
            ->range(0, 1)
            ->accessCheck(FALSE);

        $ids = $query->execute();

        return $ids ? $this->load(reset($ids)) : NULL;
    }
}