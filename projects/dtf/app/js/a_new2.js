function buildModalFiltrarPedidos(input_concepto, input_tipo) {
    console.log('=== function buildModalFiltrarPedidos() ===');

    // if(!input_concepto || !input_tipo){
    //     alert('no hay inputs necesarios para guardar el concepto seleccionado. No puedo continuar.');
    //     return;
    // }

    const titulo_head = 'Filtrar pedidos';

    const contenido = document.createElement('div');
    contenido.className = 'zzz_new';//luego mirar si lo cambio

    let cl_d_limpiar_input = 'd-flex';

    contenido.innerHTML = `
        <form>

            <p class="mensaje">
                <span>Combina parámetros para filtrar pedidos</span>
                <span class="btn btn_mostrar_todos">Mostrar todos</span>
            </p>

            
            <div class="wr_input_data_buscar form_group wr_input_general d-n-one">
                <div class="d_limpiar_input ${cl_d_limpiar_input}" onclick="limpiarInput('#buscar_pedido')">
                    <img src="images/x_white.png">
                </div>
                <input id="buscar_pedido" type="text" name="buscar_pedido" required="" placeholder=" " value="">
                <label for="buscar_pedido">Palabras</label>
            </div>




            <div id="flt_d_buscar" class="form_group wr_d_filtr d-none">
                <h5 class="h5_flex">
                    <span>Buscar pedido por palabras</span>
                    <div id="btn_todos_buscar" class="btn">Mostrar todos</div>
                </h5>
                <div class="wr_input_buscar_filtr wr_input_general">
                    <div class="d_limpiar_input ${cl_d_limpiar_input}" onclick="limpiarInput('#buscar_pedido2')">
                        <img src="images/x_white.png">
                    </div>
                    <input id="buscar_pedido2" type="text" name="buscar_pedido" required="" placeholder="Introduce texto aquí..." value="">
                </div>
            </div>





            <div id="flt_d_almacenes" class="form_group wr_d_filtr">
                <h5 class="h5_flex">
                    <span>Almacen</span>
                    <div id="btn_todos_almacenes" class="btn">Todos</div>
                </h5>
                <div id="d_almacenes_filter" class="wr_varios_btns">
                    <!-- aki todos almacenes -->
                </div>
            </div>


            <div id="flt_d_canal_venta" class="form_group wr_d_filtr">
                <h5 class="h5_flex">
                    <span>Canal de venta</span>
                    <div id="btn_todos_canal_venta" class="btn">Todos</div>
                </h5>
                <div id="d_canal_venta_filter" class="wr_varios_btns">
                    <!-- aki todos elementos de canal_venta -->
                </div>
            </div>


            <div id="flt_d_estado_pedido" class="form_group wr_d_filtr">
                <h5 class="h5_flex">
                    <span>Estado de pedido</span>
                    <div id="btn_todos_estado_pedido" class="btn">Todos</div>
                </h5>
                <div id="d_estado_pedido_filter" class="wr_varios_btns">
                    <!-- aki todos elementos de estado_pedido -->
                </div>
            </div>


            <div id="flt_d_iva_incluido" class="form_group wr_d_filtr">
                <h5 class="h5_flex">
                    <span>Estado de pedido</span>
                    <div id="btn_todos_iva_incluido" class="btn">Todos</div>
                </h5>
                <div id="d_iva_incluido_filter" class="wr_varios_btns">
                    <!-- aki todos elementos de iva_incluido -->
                </div>
            </div>
            

            <div id="flt_d_tipo_pago" class="form_group wr_d_filtr">
                <h5 class="h5_flex">
                    <span>Tipo de pago</span>
                    <div id="btn_todos_tipo_pago" class="btn">Todos</div>
                </h5>
                <div id="d_tipo_pago_filter" class="wr_varios_btns">
                    <!-- aki todos elementos de tipo_pago -->
                </div>
            </div>
            

            <div id="flt_d_estado_pago" class="form_group wr_d_filtr">
                <h5 class="h5_flex">
                    <span>Estado de pago</span>
                    <div id="btn_todos_estado_pago" class="btn">Todos</div>
                </h5>
                <div id="d_estado_pago_filter" class="wr_varios_btns">
                    <!-- aki todos elementos de estado_pago -->
                </div>
            </div>


            <div id="flt_d_canal_aviso" class="form_group wr_d_filtr">
                <h5 class="h5_flex">
                    <span>Canal de aviso</span>
                    <div id="btn_todos_canal_aviso" class="btn">Todos</div>
                </h5>
                <div id="d_canal_aviso_filter" class="wr_varios_btns">
                    <!-- aki todos elementos de canal_aviso -->
                </div>
            </div>            



        
        </form>

        <div id="regs_filtered_pedido" class="wr_block_find wr_block_filtr d-none">
            <!-- aki divs de pedidos encontrados -->
        </div>


    `;

    //==========================================================================//
    // start - variables
    //==========================================================================//

    const d_almacenes_filter = contenido.querySelector('#d_almacenes_filter'); 
    const btn_todos_almacenes = contenido.querySelector('#btn_todos_almacenes'); 

    const d_canal_venta_filter = contenido.querySelector('#d_canal_venta_filter'); 
    const btn_todos_canal_venta = contenido.querySelector('#btn_todos_canal_venta'); 
    
    const d_estado_pedido_filter = contenido.querySelector('#d_estado_pedido_filter'); 
    const btn_todos_estado_pedido = contenido.querySelector('#btn_todos_estado_pedido');  
    
    const d_iva_incluido_filter = contenido.querySelector('#d_iva_incluido_filter'); 
    const btn_todos_iva_incluido = contenido.querySelector('#btn_todos_iva_incluido'); 
    
    const d_tipo_pago_filter = contenido.querySelector('#d_tipo_pago_filter'); 
    const btn_todos_tipo_pago = contenido.querySelector('#btn_todos_tipo_pago');
    
    const d_estado_pago_filter = contenido.querySelector('#d_estado_pago_filter'); 
    const btn_todos_estado_pago = contenido.querySelector('#btn_todos_estado_pago');

    const d_canal_aviso_filter = contenido.querySelector('#d_canal_aviso_filter'); 
    const btn_todos_canal_aviso = contenido.querySelector('#btn_todos_canal_aviso'); 


    const btn_mostrar_todos = contenido.querySelector('.btn_mostrar_todos');
    btn_mostrar_todos.onclick = async () => {
        console.log('muestro todos pedidos');
        await filtrarPedidos(find_by = 'all', modal2);
    };

    //al teclear texto en la busqueda de pedido
    let timeoutBuscarPedido;

    // buscar_pedido
    const input_buscar_pedido = contenido.querySelector('#buscar_pedido');
    input_buscar_pedido.oninput = (e) => {
        console.log('=== listener --- input_buscar_pedido');
    
        const input_val = e.currentTarget.value.trim();
        console.log('input_val: ', input_val);
    
        clearTimeout(timeoutBuscarPedido);
    
        //no permito buscar al teclear menos de 2 carácteres
        if(input_val.length < 2){
            return;
        }
    
        timeoutBuscarPedido = setTimeout(async () => {
            await filtrarPedidos(find_by = 'words', modal2);
        }, 400);
    };

    // Mostrar el modal (y añadir al DOM) y guardar la referencia en modal2
    const modal2 = showModal2Content({
        titulo: titulo_head,
        overlay_position: 'top',
        contenido: contenido,
        cerrar_exterior: true
    });

    //Almacenes
    pintAlmacenesAllForFilter(d_almacenes_filter, btn_todos_almacenes, modal2);//si no hay, pinta aviso
    pintDivSelectedAllFilter(d_almacenes_filter, objFilterParamsPedido.arr_id_almacen, 'int');


    //Canal de venta
    pintCanalVentaAllForFilter(d_canal_venta_filter, btn_todos_canal_venta, modal2);//si no hay, pinta aviso
    pintDivSelectedAllFilter(d_canal_venta_filter, objFilterParamsPedido.arr_canal_venta, tipo_valor = 'string');


    //Estado de pedido
    pintEstadoPedidoAllForFilter(d_estado_pedido_filter, btn_todos_estado_pedido, modal2);//si no hay, pinta aviso
    pintDivSelectedAllFilter(d_estado_pedido_filter, objFilterParamsPedido.arr_estado_pedido, tipo_valor = 'string');

    
    //Iva incluido 
    pintIvaIncluidoAllForFilter(d_iva_incluido_filter, btn_todos_iva_incluido, modal2);//si no hay, pinta aviso
    pintDivSelectedAllFilter(d_iva_incluido_filter, objFilterParamsPedido.arr_iva_incluido, tipo_valor = 'int');


    //Tipo de pago
    pintTipoPagoAllForFilter(d_tipo_pago_filter, btn_todos_tipo_pago, modal2);//si no hay, pinta aviso
    pintDivSelectedAllFilter(d_tipo_pago_filter, objFilterParamsPedido.arr_tipo_pago, tipo_valor = 'string');


    //Estado de pago
    pintEstadoPagoAllForFilter(d_estado_pago_filter, btn_todos_estado_pago, modal2);//si no hay, pinta aviso
    pintDivSelectedAllFilter(d_estado_pago_filter, objFilterParamsPedido.arr_estado_pago, tipo_valor = 'string');


    //Canal de aviso
    pintCanalAvisoAllForFilter(d_canal_aviso_filter, btn_todos_canal_aviso, modal2);//si no hay, pinta aviso
    pintDivSelectedAllFilter(d_canal_aviso_filter, objFilterParamsPedido.arr_canal_aviso, tipo_valor = 'string');





    //despues de añadir al DOM uso .focus()
    requestAnimationFrame(async () => {
        modal2.modal2_body.querySelector('#buscar_pedido')?.focus();

        await filtrarPedidos(find_by = 'filter_params', modal2);
    });
}
//==========================================================
// end - buildModalFiltrarPedidos()
//==========================================================








//===============================================================
// start - Filter almacen
//===============================================================
function pintAlmacenesAllForFilter(contenedor, btn_todos, modal2){
    console.log('=== function pintAlmacenesAllForFilter() === '); 

    if(!contenedor){
        return;
    }

    contenedor.innerHTML = '';//reset contenedor de almacenes

    //filtro por almacen de uso si esta establecido
    if(id_almacen_uso){
        //filtro almacenes por id_almacen_uso
        objDataAlmacenes.arr_data = objDataAlmacenesBd.arr_data?.filter(item => item.id_almacen == id_almacen_uso);
        objFilterParamsPedido.arr_id_almacen = [id_almacen_uso];//siempre
    }else{
        objDataAlmacenes = structuredClone(objDataAlmacenesBd);
    }

    const hay_datos = (esObjeto(objDataAlmacenes) && objDataAlmacenes.arr_data?.length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        contenedor.innerHTML = `
            <p class="prim">No existe ningún registro de almacén.</p>
        `;
    }

    if(hay_datos){
        console.log('hay datos...');
        console.log('objDataAlmacenes: ', objDataAlmacenes); 
        
        const arr_todos_ids = objDataAlmacenes.arr_data.map(v => v.id_almacen);       

        //boton para mostrar todos almacenes
        btn_todos.onclick = async () => {
            if(!id_almacen_uso){//dejo cambiar si no hay almacen uso
                toggleAlmacenFilterAll(objFilterParamsPedido);
            }else{
                const aviso_text = `
                    <p>Con el almacen de uso seleccionado sólo se muestran los pedidos de este almacen.</p>
                    <p>Para ver otros almacenes debes quitar la selección de almacen de uso.</p>
                    <div class="btn btn_big" onclick="verAlmacenesAll('autoclose_aviso','autoclose_modal2')">Quitar almacen de uso</div>
                `;
                showToast('warn', aviso_text, 50, 'center', true, 'Atención');
                return;
            }
            pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_id_almacen, 'int');
            await filtrarPedidos(find_by = 'filter_params', modal2);
        }

        //pintar taquillas según almacén
        objDataAlmacenes.arr_data.forEach(objAlmacen => {
            console.log('objAlmacen: ', objAlmacen); 

            const id_almacen = objAlmacen.id_almacen;
            const nombre = objAlmacen.nombre

            //creo boton de almacén según almacen
            const dbtn_almacen = document.createElement('div');
            dbtn_almacen.className = 'dbtn';
            dbtn_almacen.dataset.value = id_almacen;
            dbtn_almacen.textContent = nombre;
            dbtn_almacen.onclick = async () => {
                if(!id_almacen_uso){//dejo cambiar si no hay almacen uso
                    toggleAlmacenFilterOne(objFilterParamsPedido, id_almacen);
                }else{
                    const aviso_text = `
                        <p>Con el almacen de uso seleccionado sólo se muestran los pedidos de este almacen.</p>
                        <p>Para ver otros almacenes debes quitar la selección de almacen de uso.</p>
                        <div class="btn btn_big" onclick="verAlmacenesAll('autoclose_aviso','autoclose_modal2')">Quitar almacen de uso</div>
                    `;
                    showToast('warn', aviso_text, 50, 'center', true, 'Atención');
                    return;
                }
                pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_id_almacen, 'int');
                await filtrarPedidos(find_by = 'filter_params', modal2);
            }

            // Añado al DOM
            contenedor.append(dbtn_almacen);
        });
    }
} 

function toggleAlmacenFilterAll(objFilterParams) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    const arr_todos_ids = objDataAlmacenes.arr_data.map(v => v.id_almacen);

    if (objFilterParams.arr_id_almacen.length > 0) {
        objFilterParams.arr_id_almacen = [];
    } else {
        objFilterParams.arr_id_almacen = arr_todos_ids;
    }    
}

function toggleAlmacenFilterOne(objFilterParams, id_almacen) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    id_almacen = Number(id_almacen);
    const index = objFilterParams.arr_id_almacen.indexOf(id_almacen);

    if (index === -1) {
        // No existe: añadir
        objFilterParams.arr_id_almacen.push(id_almacen);
    } else {
        // Ya existe: eliminar
        objFilterParams.arr_id_almacen.splice(index, 1);
    }
}
//===============================================================
// end - Filter Almacen
//===============================================================








//===============================================================
// start - Filter canal_venta
//===============================================================
function pintCanalVentaAllForFilter(contenedor, btn_todos, modal2){
    console.log('=== function pintCanalVentaAllForFilter() === '); 

    if(!contenedor){
        return;
    }

    contenedor.innerHTML = '';//reset contenedor de almacenes

    const hay_datos = (Object.keys(objCanalVenta).length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        contenedor.innerHTML = `
            <p class="prim">No existe ningún elemento de canal de venta.</p>
        `;
    }

    if(hay_datos){
        console.log('hay datos...');
        
        //boton para mostrar todos almacenes
        btn_todos.onclick = async () => {
            toggleCanalVentaFilterAll(objFilterParamsPedido);
            pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_canal_venta, tipo_valor = 'string');
            await filtrarPedidos(find_by = 'filter_params', modal2);
        }

        //recorrer el objeto
        Object.entries(objCanalVenta).forEach(item => {
            console.log('item: ', item);
            
            const valor = item[0];
            const nombre = item[1].nombre;
            console.log('valor: ', valor);
            console.log('nombre: ', nombre);

            //creo boton de almacén según almacen
            const dbtn_almacen = document.createElement('div');
            dbtn_almacen.className = 'dbtn';
            dbtn_almacen.dataset.value = valor;
            dbtn_almacen.textContent = nombre;
            dbtn_almacen.onclick = async () => {
                toggleCanalVentaFilterOne(objFilterParamsPedido, valor);
                pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_canal_venta, tipo_valor = 'string');
                await filtrarPedidos(find_by = 'filter_params', modal2);
            }

            // Añado al DOM
            contenedor.append(dbtn_almacen);
        });
    }
} 

function toggleCanalVentaFilterAll(objFilterParams) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    if (objFilterParams.arr_canal_venta.length > 0) {
        objFilterParams.arr_canal_venta = [];
    } else {
        objFilterParams.arr_canal_venta = [...arr_canal_venta_valores];
    }    
}

function toggleCanalVentaFilterOne(objFilterParams, valor) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    valor = String(valor);
    const index = objFilterParams.arr_canal_venta.indexOf(valor);

    if (index === -1) {// No existe: añadir        
        objFilterParams.arr_canal_venta.push(valor);
    } else {// Ya existe: eliminar        
        objFilterParams.arr_canal_venta.splice(index, 1);
    }
}
//===============================================================
// end - Filter canal_venta
//===============================================================




//===============================================================
// start - Filter estado_pedido
//===============================================================
function pintEstadoPedidoAllForFilter(contenedor, btn_todos, modal2){
    console.log('=== function pintEstadoPedidoAllForFilter() === '); 

    if(!contenedor){
        return;
    }

    contenedor.innerHTML = '';//reset contenedor de almacenes

    const hay_datos = (Object.keys(objEstadoPedido).length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        contenedor.innerHTML = `
            <p class="prim">No existe ningún elemento de canal de venta.</p>
        `;
    }

    if(hay_datos){
        console.log('hay datos...');
        
        //boton para mostrar todos almacenes
        btn_todos.onclick = async () => {
            toggleEstadoPedidoFilterAll(objFilterParamsPedido);
            pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_estado_pedido, tipo_valor = 'string');
            await filtrarPedidos(find_by = 'filter_params', modal2);
        }


        //recorrer el objeto
        Object.entries(objEstadoPedido).forEach(item => {
            console.log('item: ', item);

            const valor = item[0];
            const nombre = item[1].nombre;
            console.log('valor: ', valor);
            console.log('nombre: ', nombre);

            //creo boton de almacén según almacen
            const dbtn_almacen = document.createElement('div');
            dbtn_almacen.className = 'dbtn';
            dbtn_almacen.dataset.value = valor;
            dbtn_almacen.textContent = nombre;
            dbtn_almacen.onclick = async () => {
                toggleEstadoPedidoFilterOne(objFilterParamsPedido, valor);
                pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_estado_pedido, tipo_valor = 'string');
                await filtrarPedidos(find_by = 'filter_params', modal2);
            }

            // Añado al DOM
            contenedor.append(dbtn_almacen);
        });
    }
} 

function toggleEstadoPedidoFilterAll(objFilterParams) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    if (objFilterParams.arr_estado_pedido.length > 0) {
        objFilterParams.arr_estado_pedido = [];
    } else {
        objFilterParams.arr_estado_pedido = [...arr_estado_pedido_valores];
    }    
}

function toggleEstadoPedidoFilterOne(objFilterParams, valor) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    valor = String(valor);
    const index = objFilterParams.arr_estado_pedido.indexOf(valor);

    if (index === -1) {// No existe: añadir
        objFilterParams.arr_estado_pedido.push(valor);
    } else {// Ya existe: eliminar        
        objFilterParams.arr_estado_pedido.splice(index, 1);
    }
}
//===============================================================
// end - Filter estado_pedido
//===============================================================








//===============================================================
// start - Filter iva_incluido
//===============================================================
function pintIvaIncluidoAllForFilter(contenedor, btn_todos, modal2){
    console.log('=== function pintIvaIncluidoAllForFilter() === '); 

    if(!contenedor){
        return;
    }

    contenedor.innerHTML = '';//reset contenedor de almacenes

    const hay_datos = (Object.keys(objIvaIncluido).length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        contenedor.innerHTML = `
            <p class="prim">No existe ningún elemento de iva incluido.</p>
        `;
    }

    if(hay_datos){
        console.log('hay datos...');
        
        //boton para mostrar todos almacenes
        btn_todos.onclick = async () => {
            toggleIvaIncluidoFilterAll(objFilterParamsPedido);
            pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_iva_incluido, tipo_valor = 'int');
            await filtrarPedidos(find_by = 'filter_params', modal2);
        }


        //recorrer el objeto
        Object.entries(objIvaIncluido).forEach(item => {
            console.log('item: ', item);

            const valor = item[0];
            const nombre = item[1].nombre;
            console.log('valor: ', valor);
            console.log('nombre: ', nombre);

            //creo boton de almacén según almacen
            const dbtn_almacen = document.createElement('div');
            dbtn_almacen.className = 'dbtn';
            dbtn_almacen.dataset.value = valor;
            dbtn_almacen.textContent = nombre;
            dbtn_almacen.onclick = async () => {
                toggleIvaIncluidoFilterOne(objFilterParamsPedido, valor);
                pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_iva_incluido, tipo_valor = 'int');
                await filtrarPedidos(find_by = 'filter_params', modal2);
            }

            // Añado al DOM
            contenedor.append(dbtn_almacen);
        });
    }
} 

function toggleIvaIncluidoFilterAll(objFilterParams) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    if (objFilterParams.arr_iva_incluido.length > 0) {
        objFilterParams.arr_iva_incluido = [];
    } else {
        objFilterParams.arr_iva_incluido = [...arr_iva_incluido_valores];
    }    
}

function toggleIvaIncluidoFilterOne(objFilterParams, valor) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    valor = Number(valor);
    const index = objFilterParams.arr_iva_incluido.indexOf(valor);

    if (index === -1) {// No existe: añadir
        objFilterParams.arr_iva_incluido.push(valor);
    } else {// Ya existe: eliminar        
        objFilterParams.arr_iva_incluido.splice(index, 1);
    }
}
//===============================================================
// end - Filter iva_incluido
//===============================================================










//===============================================================
// start - Filter tipo_pago
//===============================================================
function pintTipoPagoAllForFilter(contenedor, btn_todos, modal2){
    console.log('=== function pintTipoPagoAllForFilter() === '); 

    if(!contenedor){
        return;
    }

    contenedor.innerHTML = '';//reset contenedor de almacenes

    const hay_datos = (Object.keys(objTipoPago).length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        contenedor.innerHTML = `
            <p class="prim">No existe ningún elemento de tipo de pago.</p>
        `;
    }

    if(hay_datos){
        console.log('hay datos...');
        
        //boton para mostrar todos almacenes
        btn_todos.onclick = async () => {
            toggleTipoPagoFilterAll(objFilterParamsPedido);
            pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_tipo_pago, tipo_valor = 'string');
            await filtrarPedidos(find_by = 'filter_params', modal2);
        }


        //recorrer el objeto
        Object.entries(objTipoPago).forEach(item => {
            console.log('item: ', item);

            const valor = item[0];
            const nombre = item[1].nombre;
            console.log('valor: ', valor);
            console.log('nombre: ', nombre);

            //creo boton de almacén según almacen
            const dbtn_almacen = document.createElement('div');
            dbtn_almacen.className = 'dbtn';
            dbtn_almacen.dataset.value = valor;
            dbtn_almacen.textContent = nombre;
            dbtn_almacen.onclick = async () => {
                toggleTipoPagoFilterOne(objFilterParamsPedido, valor);
                pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_tipo_pago, tipo_valor = 'string');
                await filtrarPedidos(find_by = 'filter_params', modal2);
            }

            // Añado al DOM
            contenedor.append(dbtn_almacen);
        });
    }
} 

function toggleTipoPagoFilterAll(objFilterParams) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    if (objFilterParams.arr_tipo_pago.length > 0) {
        objFilterParams.arr_tipo_pago = [];
    } else {
        objFilterParams.arr_tipo_pago = [...arr_tipo_pago_valores];
    }    
}

function toggleTipoPagoFilterOne(objFilterParams, valor) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    valor = String(valor);
    const index = objFilterParams.arr_tipo_pago.indexOf(valor);

    if (index === -1) {// No existe: añadir
        objFilterParams.arr_tipo_pago.push(valor);
    } else {// Ya existe: eliminar        
        objFilterParams.arr_tipo_pago.splice(index, 1);
    }
}
//===============================================================
// end - Filter tipo_pago
//===============================================================




//===============================================================
// start - Filter estado_pago
//===============================================================
function pintEstadoPagoAllForFilter(contenedor, btn_todos, modal2){
    console.log('=== function pintEstadoPagoAllForFilter() === '); 

    if(!contenedor){
        return;
    }

    contenedor.innerHTML = '';//reset contenedor de almacenes

    const hay_datos = (Object.keys(objEstadoPago).length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        contenedor.innerHTML = `
            <p class="prim">No existe ningún elemento de estado de pago.</p>
        `;
    }

    if(hay_datos){
        console.log('hay datos...');
        
        //boton para mostrar todos almacenes
        btn_todos.onclick = async () => {
            toggleEstadoPagoFilterAll(objFilterParamsPedido);
            pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_estado_pago, tipo_valor = 'string');
            await filtrarPedidos(find_by = 'filter_params', modal2);
        }


        //recorrer el objeto
        Object.entries(objEstadoPago).forEach(item => {
            console.log('item: ', item);

            const valor = item[0];
            const nombre = item[1].nombre;
            console.log('valor: ', valor);
            console.log('nombre: ', nombre);

            //creo boton de almacén según almacen
            const dbtn_almacen = document.createElement('div');
            dbtn_almacen.className = 'dbtn';
            dbtn_almacen.dataset.value = valor;
            dbtn_almacen.textContent = nombre;
            dbtn_almacen.onclick = async () => {
                toggleEstadoPagoFilterOne(objFilterParamsPedido, valor);
                pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_estado_pago, tipo_valor = 'string');
                await filtrarPedidos(find_by = 'filter_params', modal2);
            }

            // Añado al DOM
            contenedor.append(dbtn_almacen);
        });
    }
} 

function toggleEstadoPagoFilterAll(objFilterParams) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    if (objFilterParams.arr_estado_pago.length > 0) {
        objFilterParams.arr_estado_pago = [];
    } else {
        objFilterParams.arr_estado_pago = [...arr_estado_pago_valores];
    }    
}

function toggleEstadoPagoFilterOne(objFilterParams, valor) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    valor = String(valor);
    const index = objFilterParams.arr_estado_pago.indexOf(valor);

    if (index === -1) {// No existe: añadir
        objFilterParams.arr_estado_pago.push(valor);
    } else {// Ya existe: eliminar        
        objFilterParams.arr_estado_pago.splice(index, 1);
    }
}
//===============================================================
// end - Filter estado_pago
//===============================================================





//===============================================================
// start - Filter canal_aviso
//===============================================================
function pintCanalAvisoAllForFilter(contenedor, btn_todos, modal2){
    console.log('=== function pintCanalAvisoAllForFilter() === '); 

    if(!contenedor){
        return;
    }

    contenedor.innerHTML = '';//reset contenedor de almacenes

    const hay_datos = (Object.keys(objCanalAviso).length > 0);//true o false

    if(!hay_datos){
        console.log('no hay datos...');
        contenedor.innerHTML = `
            <p class="prim">No existe ningún elemento de canal de venta.</p>
        `;
    }

    if(hay_datos){
        console.log('hay datos...');
        
        //boton para mostrar todos almacenes
        btn_todos.onclick = async () => {
            toggleCanalAvisoFilterAll(objFilterParamsPedido);
            pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_canal_aviso, tipo_valor = 'string');
            await filtrarPedidos(find_by = 'filter_params', modal2);
        }

        //recorrer el objeto
        Object.entries(objCanalAviso).forEach(item => {
            console.log('item: ', item);
            
            const valor = item[0];
            const nombre = item[1].nombre;
            console.log('valor: ', valor);
            console.log('nombre: ', nombre);

            //creo boton de almacén según almacen
            const dbtn_almacen = document.createElement('div');
            dbtn_almacen.className = 'dbtn';
            dbtn_almacen.dataset.value = valor;
            dbtn_almacen.textContent = nombre;
            dbtn_almacen.onclick = async () => {
                toggleCanalAvisoFilterOne(objFilterParamsPedido, valor);
                pintDivSelectedAllFilter(contenedor, objFilterParamsPedido.arr_canal_aviso, tipo_valor = 'string');
                await filtrarPedidos(find_by = 'filter_params', modal2);
            }

            // Añado al DOM
            contenedor.append(dbtn_almacen);
        });
    }
} 

function toggleCanalAvisoFilterAll(objFilterParams) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    if (objFilterParams.arr_canal_aviso.length > 0) {
        objFilterParams.arr_canal_aviso = [];
    } else {
        objFilterParams.arr_canal_aviso = [...arr_canal_aviso_valores];
    }    
}

function toggleCanalAvisoFilterOne(objFilterParams, valor) {//objFilterParams => objFilterParamsPedido, objFilterParamsMovimiento
    valor = String(valor);
    const index = objFilterParams.arr_canal_aviso.indexOf(valor);

    if (index === -1) {// No existe: añadir        
        objFilterParams.arr_canal_aviso.push(valor);
    } else {// Ya existe: eliminar        
        objFilterParams.arr_canal_aviso.splice(index, 1);
    }
}
//===============================================================
// end - Filter canal_aviso
//===============================================================













function pintDivSelectedAllFilter(contenedor, arr_valores, tipo_valor='int', class_element = 'dbtn'){
    console.log('=== function pintDivSelectedAllFilter() ===');

    const elementosAll = contenedor.querySelectorAll(`.${class_element}`);

    elementosAll.forEach(elemento => {
        let valor = elemento.dataset.value;
        console.log('valor:', valor);

        if(tipo_valor == 'int'){
            valor = Number(valor);
        }else{//string
            valor = String(valor);
        }

        if (arr_valores.includes(valor)) {
            elemento.classList.add('active');
        } else {
            elemento.classList.remove('active');
        }
    });
}



async function filtrarPedidos(find_by = 'words', referencia_modal){//buscar por palabras o todos
    console.log('=== async function filtrarPedidos() ===');
    console.time('time_filtrarPedidos');

    const eid_inpt_find_pedido = referencia_modal.modal2.querySelector('#buscar_pedido');
    const eid_regs_filtered_pedido = referencia_modal.modal2.querySelector('#regs_filtered_pedido');

    let words_input_trimed = eid_inpt_find_pedido.value.trim();
    let words_input = normalizeSearchText(words_input_trimed);//quito espacios duplicados, puntuacion, tildes etc...
    let modo = 3;//eid_modo_pedido.value;
    let buscar_en = 1;//eid_buscar_en_pedido.value;
    //console.log('--- words_input: ', words_input);
    
    let filtro = {};

    //si hay id_almacen_uso, entonces siempre mostrar datos sólo de este almacen
    if(id_almacen_uso){
        filtro.id_almacen = {
            operador: '=',
            valor: Number(id_almacen_uso)
        }
    }

    /*
    
    filtro.tipo_concepto = {
        operador: '!=',
        valor: ''
    }

    filtro.id_concepto = {
        operador: '!=',//muestro todos conceptos excepto el actual de concepto que se edita o ve 
        valor: objConcepto.id_concepto
    } 
    
    */

    let objDataPedidosSmFinded;

    if(find_by == 'words'){//buscar pedidos por palabras introducidas
        if(words_input == ''){
            console.log('1. no has introducido nada....');
            let aviso_text = `<p>No has introducido nada en el campo de búsqueda. Por favor, introduce texto para buscar.</p>`;
                
            showToast('warn', aviso_text, 50, 'center', true, 'Rellena el campo de búsqueda');
            return;
        }
        
        //reasigno arr_words global
        if(words_input.includes(' ')){
            arr_words = words_input.split(' ');
        }else{
            arr_words = [words_input];
        }
    
        if(arr_words.length === 0){
            console.log('2. no has introducido nada....');
            let aviso_text = `<p>No has introducido nada en el campo de búsqueda. Por favor, introduce texto para buscar.</p>`;
                
            showToast('warn', aviso_text, 50, 'center', true, 'Rellena el campo de búsqueda');
            return;
        }
    
        objFindParamsPedidoSm.words_input = words_input;
        objFindParamsPedidoSm.modo = modo;
        objFindParamsPedidoSm.buscar_en = buscar_en;
        objFindParamsPedidoSm.findedRows = 0;//por defecto '0' luego lo actualizo si hay coincidencias
        
        objFindParamsPedidoSm.filtro = filtro;

        objDataPedidosSmFinded = await getDataPedidosFromBdByFind(objFindParamsPedidoSm);
    }


    if(find_by == 'filter_params'){//buscar pedidos por parametros de filtro introducidos
            
        objFilterParamsPedido.words_input = words_input;
        objFilterParamsPedido.modo = modo;
        objFilterParamsPedido.buscar_en = buscar_en;
        objFilterParamsPedido.findedRows = 0;//por defecto '0' luego lo actualizo si hay coincidencias

        //si hay id_almacen_uso, entonces siempre mostrar datos sólo de este almacen
        if(id_almacen_uso){
            objFilterParamsPedido.arr_id_almacen = [Number(id_almacen_uso)];
        }

        objDataPedidosSmFinded = await getDataPedidosFromBdByFind(objFilterParamsPedido);
    }


    if(find_by == 'all'){//buscar todos pedidos
        eid_inpt_find_pedido.value = '';//reset

        objFindParamsPedidoSm.words_input = '';
        objFindParamsPedidoSm.modo = modo;
        objFindParamsPedidoSm.buscar_en = buscar_en;
        objFindParamsPedidoSm.findedRows = 0;//por defecto '0' luego lo actualizo si hay coincidencias

        objFindParamsPedidoSm.filtro = filtro;
        
        if(id_almacen_uso){
            objDataPedidosSmFinded = await getDataPedidosFromBdByFind(objFindParamsPedidoSm);
        }else{
            objDataPedidosSmFinded = await getDataPedidosAllFromBd();
        }
    }

    console.log('objDataPedidosSmFinded: ', objDataPedidosSmFinded);
    
    const hay_coincidencias = (esObjeto(objDataPedidosSmFinded) && objDataPedidosSmFinded.arr_data?.length > 0);//true o false
    
    //si no hay nada...
    if(!hay_coincidencias){
        console.log('no hay coincidencias...');
        //eid_sp_icon_filtro.classList.remove('d-none');//oculto el boton de filtro ya que no hay nada para filtrar
        
        objFindParamsPedidoSm.findedRows = 0;

        eid_regs_filtered_pedido.classList.remove('d-none');
        eid_regs_filtered_pedido.innerHTML = `
            <p class="prim">
                No se han encontrado resultados con los criterios de filtro seleccionados.<br>
                Intenta otra combinación de parámetros.
            </p>
        `;
    }

    //si hay pedidos...
    if(hay_coincidencias){
        console.log('hay coincidencias...'); 
        
        objFindParamsPedidoSm.findedRows = objDataPedidosSmFinded.arr_data.length;
                
        //Resultado de búsqueda
        eid_regs_filtered_pedido.classList.remove('d-none');
        eid_regs_filtered_pedido.innerHTML = `
            <div class="wr_block_find_head">
                <div class="wr_num_regs">
                    <div class="title_regs_finded">Registros encontrados: </div>
                    <div class="num_regs_finded">${objDataPedidosSmFinded.arr_data.length}</div>
                    <div class="wr_close_item" onclick="closeDivBySelector('#regs_filtered_pedido')">
                        <span class="close">✕</span>
                    </div>
                </div>
            </div>
            <div class="wr_block_find_body">
                <!-- aki los divs de pedidos -->
            </div>
        `;

        //Recorrer el array de pedidos encontrados y crear divs para cada uno
        objDataPedidosSmFinded.arr_data.forEach((el,i,arr) => {


            const diaSemana_val = convertirToTitleCase(getDiaSemana(el.fecha_pedido));
            const fecha_pedido_val = fechaMySQLLocal('fecha_hora_corta', el.fecha_pedido);
            
            const fecha_bd = fechaMySQLLocal('solo_fecha', el.fecha_pedido);
            const fecha_val = convertirFecha(fecha_bd, 'ver','.');//de '2026-10-18' a '18.10.2026'
            const hora_val = fechaMySQLLocal('solo_hora_corta', el.fecha_pedido);
    
            const a_nombre_val = (el.a_nombre) ? escaparHTML(el.a_nombre) : '--';//almacen.nombre
            const nombre_val = (el.nombre) ? escaparHTML(el.nombre) : '';//cliente.nombre
            const telefono_val = (el.telefono) ? escaparHTML(el.telefono) : '';//cliente.nombre

            let nombre_telefono_html = '';
            if(el.nombre && el.telefono){
                nombre_telefono_html = `
                    <div class="da_nombre">${nombre_val}</div>
                    <div class="da_tel">(${telefono_val})</div>
                `;
            }else if(el.nombre) {
                nombre_telefono_html = `<div class="da_nombre">${nombre_val}</div>`;
            }else if(el.telefono){
                nombre_telefono_html = `<div class="da_tel">${telefono_val}</div>`;
            }else{
                nombre_telefono_html = `(nombre y telefono no asignados)`;
            }
            
            const total_val = (el.total) ? escaparHTML(el.total) : '';
            const total_text = (el.total) ? `${formatoImporte(total_val)} €` : '--';
            
            const total_pagado_val = (el.total_pagado) ? escaparHTML(el.total_pagado) : '';
            const total_pagado_text = (el.total_pagado) ? `${formatoImporte(total_pagado_val)} €` : '--';
    
            const cl_d_total_pagado = (total_pagado_val > 0) ? '' : 'd-none';
            const cl_da_total_pagado = (total_pagado_val > 0) ? 'da_total_pagado' : '';

            
            const d_pedido = document.createElement('div');
            d_pedido.className = 'd_pedido d_art';
            d_pedido.dataset.id_pedido = el.id_pedido;
            d_pedido.dataset.tipo_art = 'pedido';
            d_pedido.innerHTML = `
                <div class="datos_art_outer">
                    <div class="fwp datos_pedido datos_art">
                        <div class="wr_id_nombre">
                            <div class="da_nombre">Pedido:</div>
                            <div class="da_id">${el.id_pedido}</div>
                            <div class="da_diasem">${diaSemana_val}</div>
                            <div class="da_fecha">${fecha_val}</div>
                            <div class="da_hora">${hora_val}</div>
                        </div>
                        <div class="wr_id_nombre">
                            <div class="da_nombre">Almacén:</div>
                            <div class="da_id">${el.id_almacen}</div>
                            <div class="da_almacen">${a_nombre_val}</div>
                        </div>
                        <div class="wr_id_nombre">
                            <div class="da_nombre">Cliente:</div>
                            <div class="da_id">${el.id_cliente}</div>
                            <div class="wr_nombre_tel">
                                ${nombre_telefono_html}
                            </div>
                        </div>
                        <div class="bl_totales">
                            <div class="bl_totales_inner">
                                <div class="row_tot d_total">
                                    <span>Total:</span> 
                                    <span class="sp_total">${total_text}</span>
                                </div>
                                <div class="row_tot d_total_pagado ${cl_d_total_pagado}">
                                    <span>Total pagado:</span> 
                                    <span class="${cl_da_total_pagado}">${total_pagado_text}</span>
                                </div>
                            </div>
                        </div>
                    </div>               
                </div>               
            `;

            //click en div
            d_pedido.onclick = async (e) => {

                console.log('element clicked: ', e.currentTarget);
                console.log('el:', el);

                const d_pedido_clicked = e.target.closest('.d_art');
                console.log('d_pedido_clicked:', d_pedido_clicked);

                //input_id_pedido.value = el.id_pedido;//es input_id_pedido que se pasa como parametro

                //actualizo objeto de pedido con los datos del pedido seleccionado
                id_pedido = el.id_pedido;//importante
                objPedido = await getDataPedidoFromBd(id_pedido);//IMPORTANTE para cojer todos los datos necesarios
                console.log('objPedido: ', objPedido);

                verPedido(id_pedido);
                referencia_modal.cerrarModal2();//cierro modal2


                // const eid_datos_pedido_finded = document.getElementById('datos_pedido_finded');
                
                // if(eid_datos_pedido_finded){
                //     pintDatosPedidoFinded(eid_datos_pedido_finded, objPedido, input_id_pedido);

                //     eid_regs_filtered_pedido.classList.add('d-none');
                    
                //     console.log('div clicked. cierro modal2');
                //     referencia_modal.cerrarModal2();
                // }
            }

            eid_regs_filtered_pedido.querySelector('.wr_block_find_body').append(d_pedido);
        });        
        
    }

    //await update_objFindParamsPedido();

    console.timeEnd('time_filtrarPedidos');
}















async function buildModalPrecioFijo(cliente_action, id_precio_fijo = null, index_item = null) {
    console.log('=== function buildModalPrecioFijo() ===');
    
    let titulo_head = '';    
    let btn_add_nombre = '';    
    const contenido = document.createElement('div');
    contenido.className = 'zzz_new';//luego mirar si lo cambio

    //variables de formulatio
    let titulo_precio_fijo_html = '';
    let titulo_cliente_html = '';
    let id_producto_val = '';
    let precio_fijo_val = '';
    let comentario_val = '';

    let precio_fijo_item = '';


    if(index_item == null){//pago (movimiento) nuevo (no pongo !index_item ya que si es 0 -> funciona incorrectamente)
        
        titulo_head = 'Crear Precio Fijo';
        titulo_precio_fijo_html = `<span>Precio Fijo: <b>NUEVO</b></span>`;
        btn_add_nombre = 'Añadir';
        
    }else{// editar pago

        titulo_head = 'Editar Precio Fijo';
        btn_add_nombre = 'Editar';
        
        //si hay index_item -> cojo datos de cliente.arr_precios_fijos[]
        precio_fijo_item = cliente.arr_precios_fijos[index_item];
        id_producto_val = precio_fijo_item.id_producto || '';
        
        if(precio_fijo_item){ 
            titulo_precio_fijo_html = `<span>Precio fijo: <b>${precio_fijo_item.id_precio_fijo ? precio_fijo_item.id_precio_fijo : 'nuevo'}</b></span>`;

            precio_fijo_val = precio_fijo_item.precio_fijo;
            comentario_val = precio_fijo_item.comentario;
        }else{
            const aviso_text = `No se encontró el precio fijo en el índice: <b>${index_item}</b>. Revisa los datos de precios fijos.`;
            showToast('warn', aviso_text, 50, 'center', true, 'Error');
            return;
        }
    }


    //clases css
    let cl_d_limpiar_input = 'd-flex';


    //cliente
    if(cliente_action == 'nuevo'){//se crea un nuevo pedido
        titulo_cliente_html = `<span>Cliente: <b>NUEVO</b></span>`;
    }else{//si es: ver, editar, eliminar
        titulo_cliente_html = `<span>Cliente: <b>${id_cliente}</b></span>`;
    }


    //relleno formulario
    contenido.innerHTML = `
        <form class="form_precio_fijo form_modal2">

                <p class="mensaje">
                    ${titulo_precio_fijo_html}
                    ${titulo_cliente_html}
                </p>


                <!-- Producto relacionado -->
                <div class="form_group wr_input_general">
                    <select id="id_producto" name="id_producto" class="sel_productos_select sel_opt" required="">
                        <!-- aki productos -->
                    </select>
                    <label for="id_producto">Producto relacionado</label>
                </div>


                <!-- precio_fijo -->
                <div id="wr_precio_fijo" class="wr_importe form_group wr_input_general">
                    <div class="d_limpiar_input ${cl_d_limpiar_input}" onclick="limpiarInput('#precio_fijo');">
                        <img src="images/x_white.png">
                    </div>
                    <input 
                        id="precio_fijo" 
                        type="text"
                        inputmode="decimal"
                        maxlength="10"
                        name="precio_fijo" 
                        required="" 
                        placeholder=" " 
                        value="${precio_fijo_val}"
                    >
                    <label for="precio_fijo">Precio fijo</label>
                </div>
                <!-- /precio_fijo -->


                <!-- comentario -->
                <div class="form_group">
                    <div class="d_limpiar_input ${cl_d_limpiar_input}" onclick="limpiarInput('#comentario')">
                        <img src="images/x_white.png">
                    </div>
                    <textarea id="comentario" name="comentario" rows="4" required="" placeholder=" ">${comentario_val}</textarea>
                    <label class="lab_textarea" for="comentario">Comentario</label>
                </div>
                <!-- /comentario -->                


                <div class="wr_btns_form">
                    <button id="" class="btn btn_big" type="reset">Limpiar</button>
                    <button id="btn_addPrecioFijo" class="btn btn_big">${btn_add_nombre}</button>
                </div>
        
        </form>

        <div id="regs_finded_pedido_sm" class="wr_block_find d-none">
            <!-- aki divs de pedidos encontrados -->
        </div>
    `;
    
    //precio_fijo
    const eid_wr_precio_fijo = contenido.querySelector('#wr_precio_fijo');
    const input_precio_fijo = contenido.querySelector('#precio_fijo');


    // PRECIO FIJO
    input_precio_fijo.oninput = (e) => {

        let valor = e.target.value;

        // Eliminar todo excepto números y punto decimal
        valor = valor.replace(/[^0-9.]/g, '');

        // Permitir solamente un punto decimal
        const partes = valor.split('.');
        if (partes.length > 2) {
            valor = partes[0] + '.' + partes.slice(1).join('');
        }

        // Máximo dos decimales
        const [entero, decimal] = valor.split('.');
        if (decimal !== undefined) {
            valor = entero + '.' + decimal.slice(0, 2);
        }

        // Máximo 10 caracteres
        valor = valor.slice(0, 10);

        e.target.value = valor;
    };


    // Formatear al salir del input
    input_precio_fijo.onblur = (e) => {

        const valor = e.target.value;

        if (valor === '') return;

        e.target.value = Number(valor).toFixed(2);
    };


    const btn_addPrecioFijo = contenido.querySelector('#btn_addPrecioFijo');
    btn_addPrecioFijo.onclick = async (e) => {
        console.log('click en btn_addPrecioFijo');
        addPrecioFijo(e, contenido, modal2, cliente_action, id_precio_fijo, index_item);
    };


    pintProductosOptionsEnSelect(contenido.querySelector('.sel_productos_select'), id_producto_val);//relleno select de productos


    // Mostrar el modal (y añadir al DOM) y guardar la referencia en modal2
    const modal2 = showModal2Content({
        titulo: titulo_head,
        overlay_position: 'top',
        contenido: contenido,
        cerrar_exterior: true
    });

    //despues de añadir al DOM uso .focus()
    requestAnimationFrame(() => {
        const input_precio_fijo = modal2.modal2_body.querySelector('#precio_fijo');
        if(input_precio_fijo){
            input_precio_fijo.focus();
            const longitud = input_precio_fijo.value.length;
            input_precio_fijo.setSelectionRange(longitud, longitud);//colocar el cursor al final del valor
        }
    });
}







function addPrecioFijo(e, contenido, referencia_modal, cliente_action, id_precio_fijo = null, index_item = null){
    console.log('=== function addPrecioFijo() ===');

    if(e){
        console.log('hay event. no lo propago...')
        e.preventDefault();
    }

    const form_precio_fijo = contenido.querySelector('.form_precio_fijo');
    
    const id_producto = form_precio_fijo?.querySelector('#id_producto').value.trim();
    let producto_nombre = '';
    const precio_fijo = form_precio_fijo?.querySelector('#precio_fijo').value.trim();
    const comentario = form_precio_fijo?.querySelector('#comentario').value.trim();

    let errors = [];

    if(id_producto == ''){
        errors.push(`Producto relacionado`);
    }

    if(precio_fijo == '' || precio_fijo == 0){
        errors.push(`Precio fijo`);
    }
   
    if(errors.length > 0){
        
        let error_text = '';
        errors.forEach(error => {
            error_text += `<p> - ${error}</p>`;
        });
        
        let aviso_text = `<p>Por favor, rellena los siguientes datos: </p> ${error_text}`;
        
        showToast('error', aviso_text, 50, 'center', true, 'Error en los campos introducidos');
        return;
    }

    //reviso si ya existe id_producto en arr_precios_fijos
    const hay_producto_en_array = cliente.arr_precios_fijos.some((item, index) => {

        // Comprobar si es el mismo producto
        if (item.id_producto != id_producto) return false;
    
        // Si estamos editando por ID, excluir ese registro
        if (id_precio_fijo && item.id_precio_fijo == id_precio_fijo) return false;
    
        // Si estamos editando por índice, excluir ese registro
        if (Number.isInteger(index_item) && index === index_item) return false;
    
        return true;
    });

    if(hay_producto_en_array){
        let aviso_text = `
            <p>Ya existe este producto en la lista de precios fijos. </p>
            <p>Sólo se puede fijar un precio fijo por producto.</p>
            <p>Seleccióna producto que no esté en la lista. Puedes editar también el produco o precio fijo del elemento de la lista pinchando en él.</p>
        `;
        showToast('warn', aviso_text, 50, 'center', true, 'Atencion');
        return;
    }

    const item_producto = objDataProductos?.arr_data?.find(item => item.id_producto == id_producto);
    if(item_producto){
        producto_nombre = item_producto.nombre;
    }

    const objPrecioFijo = {
        id_producto: Number(id_producto),
        producto_nombre: producto_nombre,
        precio_fijo: Number(precio_fijo),
        comentario: escaparHTML(comentario),
    }
    console.log('objPrecioFijo: ',objPrecioFijo);

    if(id_precio_fijo){
        // Actualizar pago existente mediante su id_movimiento
        const itemPrecioFijoUpdate = cliente.arr_precios_fijos.find(item => item.id_precio_fijo == id_precio_fijo);
        
        if (!itemPrecioFijoUpdate) {
            const aviso_text = `No se encontró el precio fijo: <b>${id_precio_fijo}</b>. Revisa los datos de precios fijos.`;
            showToast('warn', aviso_text, 50, 'center', true, 'Error');
            return;
        }
        Object.assign(itemPrecioFijoUpdate, objPrecioFijo);

    }else if(Number.isInteger(index_item) && index_item >= 0){
        // Actualizar precio fijo mediante su índice
        const itemPrecioFijoUpdate = cliente.arr_precios_fijos[index_item];
        
        if (!itemPrecioFijoUpdate) {
            const aviso_text = `No se encontró el precio fijo en el índice: <b>${index_item}</b>. Revisa los datos de precios fijos.`;
            showToast('warn', aviso_text, 50, 'center', true, 'Error');
            return;
        }
        Object.assign(itemPrecioFijoUpdate, objPrecioFijo); 

    }else{//nuevo pago
        
        // Añadir nuevo precio fijo
        cliente.arr_precios_fijos.push(objPrecioFijo);
    }        
    console.log('cliente.arr_precios_fijos: ', cliente.arr_precios_fijos);

    const contenedor_precios_fijos = document.querySelector('#form_cliente #contenedor_precios_fijos');
    const btn_precio_fijo_plus = document.querySelector('#form_cliente #btn_precio_fijo_plus');
    const wr_precio_plus = document.querySelector('#form_cliente #wr_precio_plus');

    //pintPagosEnContenedor(contenedor_pagos, pedido_action);   
    pintPreciosFijosEnContenedor(contenedor_precios_fijos, wr_precio_plus, cliente_action);   

    //cierro modal
    referencia_modal.cerrarModal2();
}






function pintPreciosFijosEnContenedor(contenedor, wr_precio_plus, cliente_action){
    console.log('=== function pintPreciosFijosEnContenedor() === ');

    if(!contenedor || !wr_precio_plus){
        let aviso_text = `<p>No has selecionado contenedor para precios fijos o el botón '+'.`;        
        showToast('error', aviso_text, 50, 'center', true, 'Error de contenedor');
        return;
    }
    
    const contenedor_inner = contenedor.querySelector('.bl_totales_inner');
    contenedor_inner.innerHTML = '';//reset


    if(cliente.arr_precios_fijos.length > 0){//si hay precios fijos

        contenedor.classList.remove('d-none');//muestro contenedor
        wr_precio_plus.classList.remove('d-none');//muestro '+'

        // Ordeno según id_producto: primero los últimos
        cliente.arr_precios_fijos.sort((a, b) =>
            new Date(b.id_producto) - new Date(a.id_producto)
        );

        //recorrer precios fijos
        cliente.arr_precios_fijos.forEach((obj,i) => {

            const div_precio_fijo = document.createElement('div');
            div_precio_fijo.className = 'div_precio_fijo row_tot';
            div_precio_fijo.dataset.index_item = i;
            div_precio_fijo.dataset.id_producto = obj.id_producto;
            div_precio_fijo.dataset.producto_nombre = obj.producto_nombre;
            div_precio_fijo.dataset.id_precio_fijo = obj.id_precio_fijo || '';
            div_precio_fijo.innerHTML = `
                <div class="wr_parte_flex">
    
                    <div class="da_id">${obj.id_producto}</div>
    
                    <div class="wr_parte_row">
                        <div class="parte_row">
                            <div class="sp_producto_nombre">${obj.producto_nombre}</div>
                            <div class="sp_precio_fijo">${formatoImporte(obj.precio_fijo)} €</div>
                        </div>
                        <div class="parte_row da_nombre ${obj.comentario ? '' : 'd-none'}">${obj.comentario}</div>
                    </div>
    
                </div>
                
                <div class="wr_close_item">
                    <span class="close">✕</span>
                </div>
            `;
    
            div_precio_fijo.onclick = async (e) => {
                console.log('div_precio_fijo.onclick');
    
                const precio_fijo_clicked = e.currentTarget;
                console.log('precio_fijo_clicked: ',precio_fijo_clicked);
    
                //si el contenedor es de solo ver, no permito el click. 
                if(div_precio_fijo.closest('#wr_precios_fijos.solo_ver')){
                    return;
                }
    
                // Eliminar div_precio_fijo del pedido
                // Click en X para eliminar el div_precio_fijo del pedido
                if(e.target.closest('.wr_close_item')){//click sobre 'X' de cerrar div_item
                    const index_item = Number(div_precio_fijo.dataset.index_item);
    
                    cliente.arr_precios_fijos.splice(index_item, 1);//elimino del array
                    div_precio_fijo.remove();//elimino delDOM
    
                    //construyo todos los div_precio_fijo's
                    pintPreciosFijosEnContenedor(contenedor, wr_precio_plus, cliente_action);
    
                    // Mostrar mensaje si la lista queda vacía
                    if (cliente.arr_precios_fijos.length === 0) {
                        contenedor_inner.innerHTML = '';//reset
    
                        const d_prim = document.createElement('div');
                        d_prim.className = 'prim';
                        d_prim.textContent = 'Lista de precios fijos de cliente vacía.';
    
                        contenedor_inner.append(d_prim);
                    }
    
                    return;
    
                } else {//editar
                    console.log('voy a editar...');
    
                    const index_item = Number(precio_fijo_clicked.dataset.index_item);//siempre existe
    
                    //siempre existe index_item
                    buildModalPrecioFijo(cliente_action, null, index_item);
                }
            }
            
            //añado al DOM
            contenedor_inner.append(div_precio_fijo);
        });

    
    }else {
        
        const d_prim = document.createElement('div');
        d_prim.className = 'prim';
        d_prim.textContent = 'No hay precios fijos del cliente.';

        contenedor_inner.append(d_prim);
    }
     
    
    if(cliente.arr_precios_fijos.length === objDataProductos.arr_data.length){
        wr_precio_plus.classList.add('d-none');
    }
}