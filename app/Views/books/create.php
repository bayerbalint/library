<?php

use App\Models\BookModel;
$book = new BookModel();

echo <<<HTML
        <form method='post' action='/' enctype="multipart/form-data">
            <fieldset>
                <table>
                    <tr>
                        <td><label for="writerId">Író</label></td>
                        <td>
                            <select name="writerId" id="writerId">
                                {$book->getWriters()}
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="publisherId">Kiadó</label></td>
                        <td>
                            <select name="publisherId" id="publisherId">
                                {$book->getPublishers()}
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="categoryId">Kategória</label></td>
                        <td>
                            <select name="categoryId" id="categoryId">
                                {$book->getCategories()}
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="title">Cím</label></td>
                        <td><input type="text" name="title" id="title"></td>
                    </tr>
                    <tr>
                        <td><label for="coverImage">Borítókép</label></td>
                        <td><input type="file" name="coverImage" id="coverImage"></td>
                    </tr>
                    <tr>
                        <td><label for="ISBN">ISBN</label></td>
                        <td><input type="text" name="ISBN" id="ISBN"></td>
                    </tr>
                    <tr>
                        <td><label for="price">Ár</label></td>
                        <td><input type="text" name="price" id="price"></td>
                    </tr>
                    <tr>
                        <td><label for="content">Leírás</label></td>
                        <td><textarea type="text" name="content" id="content" class="content"></textarea></td>
                    </tr>
                </table>
                <hr>
                <button type="submit" name="btn-save" class="btn-save">
                    <i class="fa fa-save"></i>&nbsp;Mentés
                </button>
                <a href="/"><i class="fa fa-cancel">                    
                    </i>&nbsp;Mégse
                </a>
            </fieldset>
        </form>
    HTML;