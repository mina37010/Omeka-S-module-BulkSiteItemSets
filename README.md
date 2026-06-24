# Bulk Site Item Sets

English | [日本語](#日本語)

Bulk Site Item Sets is an Omeka S admin module for bulk managing the Item Sets assigned to a site for browsing. Administrators can append, replace, or remove Item Sets using either all Item Sets or an Omeka S Item Sets search query.

The module updates `o:site_item_set` through the standard Omeka S `sites` API. It does not write directly to the database.

## Features

- Bulk append Item Sets to a site.
- Bulk replace the current Site Item Sets for a site.
- Bulk remove matching Item Sets from a site.
- Select all Item Sets or use Omeka S Item Sets query builder conditions.
- Dry run report before applying changes.
- Confirmation screen before non-dry-run updates.
- Japanese translations for the admin interface.

## Requirements

- Omeka S 4.x.
- PHP extensions required by Omeka S.
- A user role allowed to access the module and update the selected site. The module route is available to global administrators and site administrators.

## Installation

1. Copy to `modules/BulkSiteItemSets`.
2. In the Omeka S admin, open **Modules**.
3. Install **Bulk Site Item Sets**.
4. Open **Bulk Site Item Sets** from the admin navigation, or visit `/admin/bulk-site-item-sets`.

## Configuration

This module has no global configuration.

## Usage

1. Select a target site.
2. Choose an input source.
3. If using a query source, set Item Sets query conditions.
4. Choose a mode: append, replace, or remove.
5. Run a dry run and review the report.
6. Disable dry run, submit again, review the confirmation screen, and apply the changes.

Input sources:

- **All Item Sets**: selects all Item Sets visible through the Omeka S Item Sets API.
- **Item Set search query**: selects all Item Sets matching the Omeka S query builder conditions.

For query sources, `page`, `per_page`, `limit`, and `offset` are ignored so that all matching Item Sets are included.

## Modes

- **Append**: keeps existing Site Item Sets and appends matching Item Sets that are not already assigned. Existing order is preserved.
- **Replace**: replaces the current Site Item Sets with the matching Item Sets. The input order from the API result is preserved.
- **Remove**: removes matching Item Sets from the site. The order of remaining Site Item Sets is preserved.

## Dry Run Report

Dry run does not update the site. It reports:

- Target site.
- Mode and input source.
- Query result count.
- Current Site Item Sets count.
- Selected Item Sets count.
- Unique selected Item Sets count.
- Final count after the selected mode.
- IDs to add.
- IDs to remove.

## Data

This module does not create database tables. It updates a site's `o:site_item_set` values through the Omeka S API.

Uninstalling the module removes the admin tool from Omeka S but does not delete sites, Item Sets, items, media, or site assignments.

## Copyright

Copyright (c) 2026 Asaka Hinata.

## License

This module is released under the GPL-3.0-or-later license.

---

## 日本語

[English](#bulk-site-item-sets) | 日本語

Bulk Site Item Sets は、サイトの Browse Item Sets に割り当てられているアイテムセットを一括管理するための Omeka S 管理モジュールです。管理者は、すべてのアイテムセット、または Omeka S のアイテムセット検索クエリに一致するアイテムセットを使って、追加・置換・削除を実行できます。

このモジュールは Omeka S 標準の `sites` API を通じて `o:site_item_set` を更新します。データベースへ直接書き込みません。

## 機能

- サイトへアイテムセットを一括追加。
- サイトの現在の Site Item Sets を一括置換。
- 条件に一致するアイテムセットをサイトから一括削除。
- すべてのアイテムセット、または Omeka S のアイテムセット検索条件から対象を選択。
- 更新前のドライランレポート。
- ドライランではない更新前の確認画面。
- 管理画面の日本語翻訳。

## 要件

- Omeka S 4.x。
- Omeka S が必要とする PHP 拡張。
- モジュールへアクセスし、対象サイトを更新できるユーザー権限。このモジュールの管理ルートは global administrator と site administrator が利用できます。

## インストール

1. `modules/BulkSiteItemSets` にコピーします。
2. Omeka S 管理画面で **Modules** を開きます。
3. **Bulk Site Item Sets** をインストールします。
4. 管理ナビゲーションの **Bulk Site Item Sets** を開くか、`/admin/bulk-site-item-sets` にアクセスします。

## 設定

このモジュールにはグローバル設定はありません。

## 使い方

1. 対象サイトを選択します。
2. 入力元を選択します。
3. クエリ入力を使う場合は、アイテムセット検索条件を設定します。
4. 追加、置換、削除のいずれかのモードを選択します。
5. ドライランを実行し、レポートを確認します。
6. ドライランを外して再送信し、確認画面で内容を確認してから変更を適用します。

入力元:

- **All Item Sets**: Omeka S の Item Sets API から取得できるすべてのアイテムセットを対象にします。
- **Item Set search query**: Omeka S のクエリビルダー条件に一致するすべてのアイテムセットを対象にします。

クエリ入力では、`page`、`per_page`、`limit`、`offset` は無視され、条件に一致するすべてのアイテムセットが対象になります。

## モード

- **Append**: 既存の Site Item Sets を残し、未割り当ての対象アイテムセットを末尾に追加します。既存の順序は維持されます。
- **Replace**: 現在の Site Item Sets を対象アイテムセットに置き換えます。API 結果の入力順を維持します。
- **Remove**: 対象アイテムセットをサイトから削除します。残る Site Item Sets の順序は維持されます。

## ドライランレポート

ドライランではサイトを更新せず、次の内容を表示します。

- 対象サイト。
- モードと入力元。
- 検索結果件数。
- 現在の Site Item Sets 件数。
- 選択されたアイテムセット件数。
- 重複除去後のアイテムセット件数。
- 選択したモード適用後の最終件数。
- 追加予定 ID。
- 削除予定 ID。

## データ

このモジュールはデータベーステーブルを作成しません。Omeka S API を通じてサイトの `o:site_item_set` を更新します。

モジュールをアンインストールしても、サイト、アイテムセット、アイテム、メディア、サイト割り当ては削除されません。

## Copyright

Copyright (c) 2026 浅香ひなた (Asaka Hinata).

## ライセンス

このモジュールは GPL-3.0-or-later ライセンスで公開します。
